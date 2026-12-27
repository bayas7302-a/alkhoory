// Optional tags added to every page at serve time (set in cPanel → Environment variables, then Restart):
//   GTM_ID=GTM-XXXXXXX        Google Tag Manager
//   CLARITY_ID=xxxxxxxxxx     Microsoft Clarity (session recordings + heatmaps). Skip it if Clarity is added inside GTM.
export function tagSnippets() {
  const gtm = /^GTM-[A-Z0-9]{4,12}$/.test(process.env.GTM_ID || '') ? process.env.GTM_ID : ''
  const clarity = /^[a-z0-9]{6,16}$/.test(process.env.CLARITY_ID || '') ? process.env.CLARITY_ID : ''
  let head = '', body = ''
  if (gtm) {
    head += `<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','${gtm}');</script>`
    body += `<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=${gtm}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>`
  }
  if (clarity) {
    head += `<script>(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,"clarity","script","${clarity}");</script>`
  }
  return { head, body }
}
