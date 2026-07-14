(function () {
    const wrapper = document.getElementById('crmWrapper');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');
    const loader = document.getElementById('crmLoader');

    function closeMobileSidebar() {
        wrapper?.classList.remove('sidebar-open');
    }

    sidebarToggle?.addEventListener('click', function () {
        if (window.innerWidth < 992) {
            wrapper.classList.toggle('sidebar-open');
        } else {
            wrapper.classList.toggle('sidebar-collapsed');
        }
    });

    sidebarBackdrop?.addEventListener('click', closeMobileSidebar);

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) {
            closeMobileSidebar();
        }
    });

    window.showLoader = function () { loader?.classList.remove('d-none'); };
    window.hideLoader = function () { loader?.classList.add('d-none'); };

    document.querySelectorAll('form[data-loading]').forEach(function (form) {
        form.addEventListener('submit', function () { showLoader(); });
    });

    if (window.jQuery) {
        $('.select2').select2({ theme: 'bootstrap-5', width: '100%' });
    }

    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            const form = el.closest('form');
            const message = el.getAttribute('data-confirm') || 'Are you sure?';

            if (window.Swal) {
                Swal.fire({
                    title: 'Confirm',
                    text: message,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#111827',
                    cancelButtonColor: '#6B7280',
                    confirmButtonText: 'Continue',
                    buttonsStyling: true,
                    customClass: {
                        popup: 'rounded-3',
                        confirmButton: 'btn btn-primary',
                        cancelButton: 'btn btn-outline-secondary'
                    }
                }).then(function (result) {
                    if (result.isConfirmed && form) form.submit();
                });
            } else if (window.confirm(message) && form) {
                form.submit();
            }
        });
    });
})();
