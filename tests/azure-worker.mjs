import assert from 'node:assert/strict'
import {createHmac} from 'node:crypto'
import worker from '../deploy/azure/worker.mjs'

const env = {ORIGIN_SECRET: 'b'.repeat(64), SCHEDULER_SECRET: 'a'.repeat(64)}
const domain = 'https://fresapos.karedit.com.mx'
const origin = 'https://fresapos-hqd3fpgsgdgagmbm.westus3-01.azurewebsites.net'
const request = new Request(domain + '/livewire/update?x=1', {
  method: 'POST', body: 'payload', headers: {'CF-Connecting-IP': '192.0.2.3',
    'X-Fresa-IP': 'spoof', 'X-Forwarded-Host': 'evil', Forwarded: 'evil',
    Cookie: 'session=abc', 'X-Fresa-Origin': 'false', 'X-Signature': 'fake'}
})
globalThis.fetch = async (upstream, options) => {
  assert.equal(options.redirect, 'manual')
  assert.equal(options.cache, 'no-store')
  assert.equal(upstream.url, origin + '/livewire/update?x=1')
  assert.equal(upstream.method, 'POST')
  assert.equal(await upstream.text(), 'payload')
  assert.equal(upstream.headers.get('Cookie'), 'session=abc')
  assert.equal(upstream.headers.get('X-Fresa-IP'), '192.0.2.3')
  assert.equal(upstream.headers.get('X-Fresa-Origin'), env.ORIGIN_SECRET)
  for (const name of ['Forwarded', 'X-Forwarded-Host', 'X-Signature']) assert(!upstream.headers.has(name))
  return new Response(null, {status: 302, headers: {Location: origin + '/login', 'Set-Cookie': 's=x; Secure'}})
}
const response = await worker.fetch(request, env)
assert.equal(response.headers.get('Location'), domain + '/login')
assert.equal(response.headers.get('Cache-Control'), 'private, no-store')
assert.equal(response.headers.get('Set-Cookie'), 's=x; Secure')
assert.equal((await worker.fetch(new Request('http://fresapos.karedit.com.mx'), env)).status, 403)
globalThis.fetch = async (url, options) => {
  assert.equal(url, origin + '/internal/scheduler')
  assert.equal(options.headers['X-Signature'], createHmac('sha256', env.SCHEDULER_SECRET)
    .update('POST\n/internal/scheduler\n120').digest('hex'))
  return new Response(null, {status: 204})
}
await worker.scheduled({scheduledTime: 121000}, env)
globalThis.fetch = async () => new Response(null, {status: 503})
await assert.rejects(worker.scheduled({scheduledTime: 121000}, env), /HTTP 503/)
assert.equal((await worker.fetch(new Request(domain + '/internal/scheduler'), env)).status, 403)

// Fin de semana local completo, incluido el cambio de fecha UTC.
const start = Date.parse('2026-12-26T00:00:00-06:00')
const calls = []
const hourly = {...env, SCHEDULER_MODE: 'hourly'}
globalThis.fetch = async (url, options) => {
  assert.equal(url, origin + '/internal/scheduler')
  const stamp = options.headers['X-Tick']
  assert.equal(options.headers['X-Signature'], createHmac('sha256', env.SCHEDULER_SECRET)
    .update('POST\n/internal/scheduler\n' + stamp).digest('hex'))
  calls.push(Number(stamp))
  return new Response(null, {status: 204})
}
for (let minute = 0; minute < 48 * 60; minute++) {
  await worker.scheduled({scheduledTime: start + minute * 60000}, hourly)
}
assert.deepEqual(calls, Array.from({length: 48}, (_, hour) => start / 1000 + hour * 3600))
await assert.rejects(worker.scheduled({scheduledTime: start}, {...env, SCHEDULER_MODE: 'typo'}), /Invalid/)
assert.equal(calls.length, 48)

// Sesiones, API y descargas. La prueba no hace solicitudes a Azure.
const headers = {'CF-Connecting-IP': '192.0.2.4', 'X-CSRF-TOKEN': 'test-csrf',
  Authorization: 'Bearer test-only', 'X-Tick': 'ignored', 'X-Real-IP': 'spoof'}
const cookies = ['session=a; Secure; HttpOnly', 'XSRF-TOKEN=b; Secure']
const bytes = new Uint8Array([0, 1, 127, 128, 255])
for (const [extension, mime] of [['pdf', 'application/pdf'],
  ['xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']]) {
  const file = '/reports/export.' + extension + '?page=2'
  const disposition = 'attachment; filename="export.' + extension + '"'
  globalThis.fetch = async (upstream, options) => {
    assert.equal(upstream.url, origin + file)
    assert.equal(options.cache, 'no-store')
    assert.equal(upstream.headers.get('Authorization'), headers.Authorization)
    assert.equal(upstream.headers.get('X-CSRF-TOKEN'), 'test-csrf')
    assert(!upstream.headers.has('X-Tick'))
    assert(!upstream.headers.has('X-Real-IP'))
    const reply = new Response(bytes, {headers: {'Content-Type': mime, 'Content-Disposition': disposition}})
    for (const cookie of cookies) reply.headers.append('Set-Cookie', cookie)
    return reply
  }
  const download = await worker.fetch(new Request(domain + file, {headers}), env)
  assert.equal(download.headers.get('Content-Disposition'), disposition)
  assert.equal(download.headers.get('Content-Type'), mime)
  assert.deepEqual(download.headers.getSetCookie(), cookies)
  assert.deepEqual(new Uint8Array(await download.arrayBuffer()), bytes)
}
globalThis.fetch = async () => assert.fail('No debe contactar el origen')
assert.equal((await worker.fetch(new Request(domain, {headers}), {})).status, 503)
assert.equal((await worker.fetch(new Request(domain), env)).status, 503)
assert.equal((await worker.fetch(new Request('https://invalid.example', {headers}), env)).status, 403)
