// setCookie(name, value, {days, maxAgeSeconds, path, domain, secure, sameSite})
// setCookie(name, value, { days: 1, path: '/', secure: true, sameSite: 'None' });
function setCookie(name, value, opts = {}) {
    if (!name) return;

    const encodedName = encodeURIComponent(name);
    const encodedValue = encodeURIComponent(value);
  
    let cookie = `${encodedName}=${encodedValue}`;
    const d = new Date();
    d.setTime(d.getTime() + Number(1) * 24 * 60 * 60 * 1000);
    cookie += `; Expires=${d.toUTCString()}`;
    cookie += `; Path=/`;
    
    if (opts.domain) cookie += `; Domain=${opts.domain}`;
    if (opts.secure) cookie += `; Secure`;
    if (opts.sameSite) cookie += `; SameSite=${opts.sameSite}`; 
  
    document.cookie = cookie;
  }
  
  // getCookie(name) -> value|null
  // function getCookie(name) {
  //   const encodedName = encodeURIComponent(name) + "=";
  //   const parts = document.cookie.split(';');
  //   for (let p of parts) {
  //     p = p.trim();
  //     if (p.indexOf(encodedName) === 0) {
  //       return decodeURIComponent(p.substring(encodedName.length));
  //     }
  //   }
  //   return null;
  // }

  function getCookie(name) {
    const value = `; ${document.cookie}`;
    const parts = value.split(`; ${name}=`);
    if (parts.length === 2) return decodeURIComponent(parts.pop().split(';').shift());
  }
  
  // deleteCookie(name, {path, domain})
  //deleteCookie(name, value, { path: '/', secure: true, sameSite: 'None' });
  function deleteCookie(name, opts = {}) {
    // To delete, set expires in past (or max-age=0)
    setCookie(name, '', {
      days: -1,
      path: opts.path,
      sameSite: opts.sameSite,
      secure: opts.secure
    });
  }
  