// Minimal placeholder for form-utils used by auth pages.
// Add helpers here if you need shared form utilities.
window.FormUtils = window.FormUtils || {};

// Example helper: basic serialize form to object (optional usage)
window.FormUtils.serialize = function(form){
    var obj = {};
    if (!form || !form.elements) return obj;
    Array.prototype.forEach.call(form.elements, function(el){
        if (!el.name) return;
        if (el.type === 'checkbox') {
            obj[el.name] = el.checked;
            return;
        }
        obj[el.name] = el.value;
    });
    return obj;
};
