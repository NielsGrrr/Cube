// resources/js/cookies.js

// On attend que la librairie soit chargée
document.addEventListener("DOMContentLoaded", function () {

    if (typeof tarteaucitron !== 'undefined') {
        tarteaucitron.init({
            "privacyUrl": "/confidentialite", /* ⚠️ URL en dur ici, pas de Blade */
            "bodyPosition": "bottom",
            "hashtag": "#tarteaucitron",
            "cookieName": "tarteaucitron",
            "orientation": "bottom",
            "groupServices": false,
            "serviceDefaultState": "wait",
            "showAlertSmall": false,
            "cookieslist": false,
            "closePopup": false,
            "showIcon": true,
            "iconPosition": "BottomRight",
            "adblocker": false,
            "DenyAllCta": true,
            "AcceptAllCta": true,
            "highPrivacy": true,
            "handleBrowserDNTRequest": false,
            "removeCredit": false,
            "moreInfoLink": true,
            "useExternalCss": false,
            "useExternalJs": false,
            "readmoreLink": ""
        });
    }
});