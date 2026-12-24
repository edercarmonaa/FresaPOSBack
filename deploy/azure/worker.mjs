const host = 'fresapos.karedit.com.mx'
const origin = 'fresapos-hqd3fpgsgdgagmbm.westus3-01.azurewebsites.net'
const path = '/internal/scheduler'

export default {
  async fetch(request, env) {
    const url = new URL(request.url)
    if (url.host !== host || url.protocol !== 'https:' || url.pathname === path)
      return new Response(null, {status: 403})
    const ip = request.headers.get('CF-Connecting-IP')
    if (!ip || !env.ORIGIN_SECRET) return new Response(null, {status: 503})
    url.host = origin
    const upstream = new Request(url, request)
    for (const name of [...upstream.headers.keys()]) {
      if (/^(host$|forwarded$|x-forwarded-|x-real-ip$|x-tick$|x-signature$|x-fresa-)/i.test(name))
        upstream.headers.delete(name)
    }
    upstream.headers.set('X-Fresa-Origin', env.ORIGIN_SECRET)
    upstream.headers.set('X-Fresa-IP', ip)
    const result = await fetch(upstream, {redirect: 'manual', cache: 'no-store'})
    const response = new Response(result.body, result)
    response.headers.set('Cache-Control', 'private, no-store')
    const location = response.headers.get('Location')
    if (location) {
      const target = new URL(location, url)
      if (target.hostname === origin) {
        target.host = host
        target.protocol = 'https:'
        response.headers.set('Location', target.href)
      }
    }
    return response
  },

  async scheduled(event, env) {
    // Permite conservar un Cron por minuto compartido con otras tareas del Worker.
    const mode = env.SCHEDULER_MODE ?? 'minute'
    if (mode !== 'minute' && mode !== 'hourly') throw new Error('Invalid SCHEDULER_MODE')
    if (mode === 'hourly' && new Date(event.scheduledTime).getUTCMinutes() !== 0) return
    const stamp = String(Math.floor(event.scheduledTime / 60000) * 60)
    const encode = text => new TextEncoder().encode(text)
    const key = await crypto.subtle.importKey('raw', encode(env.SCHEDULER_SECRET),
      {name: 'HMAC', hash: 'SHA-256'}, false, ['sign'])
    const mac = await crypto.subtle.sign('HMAC', key, encode('POST\n' + path + '\n' + stamp))
    const signature = Array.from(new Uint8Array(mac), b => b.toString(16).padStart(2, '0')).join('')
    const result = await fetch('https://' + origin + path, {
      method: 'POST', redirect: 'manual', cache: 'no-store',
      headers: {'X-Fresa-Origin': env.ORIGIN_SECRET, 'X-Fresa-IP': '127.0.0.1',
        'X-Tick': stamp, 'X-Signature': signature}
    })
    if (result.status !== 204) throw new Error('Scheduler HTTP ' + result.status)
  }
}
