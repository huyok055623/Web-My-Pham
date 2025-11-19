// Lightweight loader to include the site's main auth logic
// This file exists so pages that reference "script.js" under /auth/ don't 404.
(function(){
    try {
        // Nếu class đã được định nghĩa hoặc script đã có trên trang thì không chèn nữa
        if (window.Skincareform) {
            console.log('Skincareform already loaded');
            return;
        }
        
        var scriptTags = document.querySelectorAll('script[src*="auth.js"]');
        if (scriptTags.length > 0) {
            console.log('auth.js already loaded');
            return;
        }

        console.log('Loading auth.js...');
        var s = document.createElement('script');
        s.src = '../auth.js';  // Từ auth/ đi lên và tải auth.js
        s.defer = false;
        s.async = false;
        s.onload = function() { console.log('auth.js loaded'); };
        s.onerror = function() { console.error('Failed to load auth.js'); };
        document.head.appendChild(s);
    } catch (e) {
        console.error('Failed to load /auth.js', e);
    }
})();

