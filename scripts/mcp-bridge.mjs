#!/usr/bin/env node
import http from 'node:http';
import https from 'node:https';
import readline from 'node:readline';

const MCP_URL = process.env.MCP_URL || 'https://jasamaintenancetrafo.com/mcp';
const MCP_AUTH_URL = process.env.MCP_AUTH_URL || `${MCP_URL.replace(/\/+$/, '')}/auth`;
const MCP_EMAIL = process.env.MCP_EMAIL || '';
const MCP_PASSWORD = process.env.MCP_PASSWORD || '';
let activeToken = process.env.MCP_TOKEN || '';

const targetUrl = new URL(MCP_URL);
const authUrl = new URL(MCP_AUTH_URL);

function httpPostJson(urlObj, payloadObj, headers = {}) {
  return new Promise((resolve, reject) => {
    const client = urlObj.protocol === 'https:' ? https : http;
    const body = Buffer.from(
      typeof payloadObj === 'string' ? payloadObj : JSON.stringify(payloadObj),
      'utf8'
    );
    const req = client.request(
      urlObj,
      {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'Content-Length': body.length,
          'User-Agent': 'Antigravity-MCP-Bridge/1.0',
          ...headers,
        },
        timeout: 60000,
      },
      (res) => {
        const chunks = [];
        res.on('data', (chunk) => chunks.push(chunk));
        res.on('end', () => {
          const text = Buffer.concat(chunks).toString('utf8').trim();
          resolve({ status: res.statusCode || 500, body: text });
        });
      }
    );

    req.on('timeout', () => {
      req.destroy(new Error('Upstream MCP HTTP request timed out'));
    });

    req.on('error', reject);
    req.write(body);
    req.end();
  });
}

async function ensureToken(forceRefresh = false) {
  if (activeToken && !forceRefresh) {
    return activeToken;
  }
  if (!MCP_EMAIL || !MCP_PASSWORD) {
    if (activeToken) return activeToken;
    throw new Error('MCP_TOKEN or (MCP_EMAIL + MCP_PASSWORD) is required for Super Admin authentication.');
  }

  const res = await httpPostJson(authUrl, {
    email: MCP_EMAIL,
    password: MCP_PASSWORD,
  });

  let parsed = {};
  try {
    parsed = JSON.parse(res.body || '{}');
  } catch {
    throw new Error(`Auth HTTP ${res.status}: ${res.body.slice(0, 200)}`);
  }

  if (res.status >= 400 || !parsed.token) {
    throw new Error(parsed.error || `Super Admin authentication failed (HTTP ${res.status})`);
  }

  activeToken = parsed.token;
  return activeToken;
}

async function forwardJsonRpc(rawLine) {
  let token = await ensureToken(false);
  let res = await httpPostJson(targetUrl, rawLine, {
    'Authorization': `Bearer ${token}`,
  });

  if (res.status === 401 && MCP_EMAIL && MCP_PASSWORD) {
    token = await ensureToken(true);
    res = await httpPostJson(targetUrl, rawLine, {
      'Authorization': `Bearer ${token}`,
    });
  }

  return res;
}

const rl = readline.createInterface({
  input: process.stdin,
  crlfDelay: Infinity,
});

let queue = Promise.resolve();

rl.on('line', (line) => {
  queue = queue.then(() => handleLine(line)).catch(() => {});
});

async function handleLine(line) {
  const trimmed = line.trim();
  if (!trimmed) return;

  let msg;
  try {
    msg = JSON.parse(trimmed);
  } catch {
    process.stdout.write(JSON.stringify({
      jsonrpc: '2.0',
      id: null,
      error: { code: -32700, message: 'Parse error' },
    }) + '\n');
    return;
  }

  try {
    const res = await forwardJsonRpc(trimmed);

    if (msg.id === undefined) {
      return;
    }

    if (res.status >= 400 && !res.body.startsWith('{')) {
      process.stdout.write(JSON.stringify({
        jsonrpc: '2.0',
        id: msg.id ?? null,
        error: {
          code: -32000,
          message: `HTTP ${res.status}: ${res.body.slice(0, 300)}`,
        },
      }) + '\n');
      return;
    }

    if (res.body) {
      process.stdout.write(res.body + '\n');
    }
  } catch (err) {
    if (msg.id !== undefined) {
      process.stdout.write(JSON.stringify({
        jsonrpc: '2.0',
        id: msg.id ?? null,
        error: {
          code: -32000,
          message: err?.message || 'Bridge transport error',
        },
      }) + '\n');
    }
  }
}
