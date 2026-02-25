
function esPaisUE(codigoPais) {
  return true; //Para todos los paises, comentar si piden que sea solo Europa.
  const paisesUE = [
    'AT', 'BE', 'BG', 'CY', 'CZ', 'DE', 'DK', 'EE', 'ES', 'FI',
    'FR', 'GR', 'HR', 'HU', 'IE', 'IT', 'LT', 'LU', 'LV', 'MT',
    'NL', 'PL', 'PT', 'RO', 'SE', 'SI', 'SK'
  ];
  return paisesUE.includes(codigoPais);
}


// Verificamos que existe la cookie de consentimiento.
var cookies_consent = function() {
    // Verificamos si el país es de la UE
    if (esPaisUE(global_country_code)) {
        // Verificamos si las cookies de consentimiento ya están establecidas
        if (!document.cookie.split("; ").some(cookie => cookie.startsWith('consentCookies='))) {
            document.getElementById("consent-modal").style.display = "flex";
            return;
        }
    }
    cerrarModal();
};


var listen_modal = function(){

    // Escucha boton personalizar
    document.getElementById("customize").addEventListener("click", function () {
        document.getElementById("consent-modal").style.display = "none";
        document.getElementById("consent-modal-customize").style.display = "flex";
    });

    document.getElementById('close-consent-customize').addEventListener('click', function() {
        document.getElementById("consent-modal-customize").style.display = "none";
        document.getElementById("consent-modal").style.display = "flex";
    });

    document.getElementById('customize-opc').addEventListener('click', function() {
        customizeCookies();
    });

    // Escucha boton aceptar
    ["accept", "accept-all"].forEach(function(id) {
        var btn = document.getElementById(id);
        if (btn) {
            btn.addEventListener("click", function () {
                aceptarCookies();
            });
        }
    });

    // Escucha boton rechazar
    ["decline", "decline-all"].forEach(function(id) {
        var btn = document.getElementById(id);
        if (btn) {
            btn.addEventListener("click", function () {
                rechazarCookies();
            });
        }
    });
}

function cerrarModal() {
    document.getElementById("consent-modal").style.display = "none";
    document.getElementById("consent-modal-customize").style.display = "none";
}

function aceptarCookies() {
    document.getElementById('cookie-analytics').checked = true;
    document.getElementById('cookie-ads').checked = true;
    customizeCookies()
}

function customizeCookies() {
  const fechaExpiracion = new Date();
  fechaExpiracion.setFullYear(fechaExpiracion.getFullYear() + 1); // 1 año de duración

  const cookies = [
    { id: "cookie-analytics", name: "cookiAnalytics" },
    { id: "cookie-ads", name: "cookiAds" }
  ];

  cookies.forEach(cookie => {
    const checked = document.getElementById(cookie.id).checked;
    document.cookie = `${cookie.name}=${checked}; expires=${fechaExpiracion.toUTCString()}; path=/`;
  });

  document.cookie = `consentCookies=true; expires=${fechaExpiracion.toUTCString()}; path=/`;

  // Debug: mostrar cookies actuales
  console.log(document.cookie.split("; "));

  // Enviar evento personalizado a GTM
  window.dataLayer.push({ event: "updatecookies" });
  cerrarModal();
}

function rechazarCookies() {
    const fechaExpiracion = new Date();
    fechaExpiracion.setDate(fechaExpiracion.getDate() + 1);
  
    // Crear la cookie
    document.cookie = `consentCookies=false; expires=${fechaExpiracion.toUTCString()}; path=/`;
  
    // Enviar evento personalizado a GTM
    window.dataLayer.push({ 'event': 'updatecookies' });
    cerrarModal();
}