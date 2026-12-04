document.querySelectorAll('input[type="date"]').forEach(function (el) {
    el.addEventListener('click', function () {
        if (typeof el.showPicker === 'function') {
            try { el.showPicker(); } catch (e) { /* abaikan */ }
        }
    });
});