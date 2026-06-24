/* ── Scroll-reveal animations ── */
(function () {
    var revealEls = document.querySelectorAll('.reveal');
    if (!revealEls.length) return;

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        revealEls.forEach(function (el) { observer.observe(el); });
    } else {
        revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    }
})();

/* ── Sticky nav shrink on scroll ── */
(function () {
    var nav = document.querySelector('.site-nav');
    if (!nav) return;

    var onScroll = function () {
        var scrollY = window.scrollY || window.pageYOffset;
        if (scrollY >= 100) {
            nav.classList.add('is-scrolled');
        } else if (scrollY < 60) {
            nav.classList.remove('is-scrolled');
        }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
})();

/* ── Animated counters ── */
(function () {
    var counters = document.querySelectorAll('.counter_number');
    if (!counters.length) return;

    function animateCounter(el) {
        var text = el.textContent.trim();
        var match = text.match(/([\d,]+)/);
        if (!match) return;

        var target = parseInt(match[1].replace(/,/g, ''), 10);
        var suffix = text.replace(match[0], '');
        var duration = 1800;
        var start = performance.now();

        function step(now) {
            var progress = Math.min((now - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            var current = Math.floor(eased * target);
            el.textContent = current.toLocaleString() + suffix;
            if (progress < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }

    if ('IntersectionObserver' in window) {
        var counterObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(function (el) { counterObserver.observe(el); });
    }
})();

/* ── Smooth popup open/close ── */
function openPopup() {
    var overlay = document.querySelector('.overlay');
    var popup = document.getElementById('popstatic');
    if (!overlay || !popup) return;
    overlay.style.display = 'block';
    popup.style.display = 'block';
    document.body.style.overflow = 'hidden';
    requestAnimationFrame(function () {
        overlay.style.opacity = '1';
    });
}

function closePopup() {
    var overlay = document.querySelector('.overlay');
    var popup = document.querySelector('.popupmain');
    if (!overlay || !popup) return;
    overlay.style.opacity = '0';
    setTimeout(function () {
        overlay.style.display = 'none';
        popup.style.display = 'none';
        document.body.style.overflow = '';
    }, 250);
}

document.addEventListener('DOMContentLoaded', function () {
    var phoneNum2 = document.getElementById('phoneNum2');
    if (phoneNum2) {
        phoneNum2.addEventListener('input', function (e) {
            var x = e.target.value.replace(/\D/g, '').match(/(\d{0,3})(\d{0,3})(\d{0,4})/);
            e.target.value = !x[2] ? x[1] : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
        });
    }

    var floatingPhone = document.getElementById('floatingPhone');
    if (floatingPhone) {
        floatingPhone.addEventListener('input', function (e) {
            var x = e.target.value.replace(/\D/g, '').match(/(\d{0,3})(\d{0,3})(\d{0,4})/);
            e.target.value = !x[2] ? x[1] : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    var dropdown = document.querySelector('.site-nav .nav-item.dropdown');
    var dropdownToggle = dropdown && dropdown.querySelector('.dropdown-toggle');
    var dropdownMenu = dropdown && dropdown.querySelector('.dropdown-menu');
    var dropdownIcon = document.querySelector('#dropdownIcon');

    if (!dropdownToggle || !dropdownMenu) {
        return;
    }

    dropdownToggle.addEventListener('click', function (e) {
        e.preventDefault();
        /* Desktop uses CSS hover; click toggle only for mobile/offcanvas */
        if (window.matchMedia('(min-width: 1200px)').matches) {
            return;
        }
        var isOpen = dropdownMenu.classList.contains('show');
        dropdownMenu.classList.toggle('show', !isOpen);
        if (dropdownIcon) {
            dropdownIcon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
        }
    });
});

$(".closePop,.overlay").click(function () {
    closePopup();
});

$('.popstatic').click(function () {
    $('.centercont.static').removeClass('d-none');
    openPopup();
});

$('.closeico,.overlay').click(function () {
    closePopup();
});

$(document).ready(function () {
    function performSearch1() {
        $('.search-data tbody').html('');
        $('.search-data').css('display', 'none');
        var searchText = $('#trademark_search_input').val();
        if (searchText === '') {
            return;
        }

        fetch("https://innova-labs.net:9094/trademarks/search?name=" + encodeURIComponent(searchText) + "&page=1&count=10", { method: 'GET' })
            .then(function (response) { return response.json(); })
            .then(function (result) {
                if (result.elements && result.elements.length > 0) {
                    result.elements.forEach(function (item) {
                        $(".search-data tbody").append(
                            '<tr><td>' + item.markIdentification + '</td><td>' + item.owners[0].partyName + '</td><td>' + item.serialNumber + '</td><td>' + item.filingDate + '</td></tr>'
                        );
                    });
                } else {
                    $(".search-data tbody").append(
                        '<tr><td colspan="4">No Trademark Found For ' + searchText + '</td></tr>'
                    );
                }
                $('.search-data').css('display', 'block');
            })
            .catch(function (error) { console.log('error', error); });
    }

    function performSearch2() {
        $('.search-data2 tbody').html('');
        $('.search-data2').css('display', 'none');
        var searchText = $('#trademark_search_input2').val();
        if (searchText === '') {
            return;
        }

        fetch("https://innova-labs.net:9094/trademarks/search?name=" + encodeURIComponent(searchText) + "&page=1&count=10", { method: 'GET' })
            .then(function (response) { return response.json(); })
            .then(function (result) {
                if (result.elements && result.elements.length > 0) {
                    result.elements.forEach(function (item) {
                        $(".search-data2 tbody").append(
                            '<tr><td>' + item.markIdentification + '</td><td>' + item.owners[0].partyName + '</td><td>' + item.serialNumber + '</td><td>' + item.filingDate + '</td></tr>'
                        );
                    });
                } else {
                    $(".search-data2 tbody").append(
                        '<tr><td colspan="4">No Trademark Found For ' + searchText + '</td></tr>'
                    );
                }
                $('.search-data2').css('display', 'block');
            })
            .catch(function (error) { console.log('error', error); });
    }

    $(document).on('click', '.srch-btn', performSearch1);
    $(document).on('click', '.srch-btn2', performSearch2);

    $('#trademark_search').on('submit', function (event) {
        event.preventDefault();
        performSearch1();
    });

    $('#trademark_search_sec2').on('submit', function (event) {
        event.preventDefault();
        performSearch2();
    });

    $('#trademark_search_input').on('keypress', function (event) {
        if (event.which === 13) {
            event.preventDefault();
            performSearch1();
        }
    });

    $('#trademark_search_input2').on('keypress', function (event) {
        if (event.which === 13) {
            event.preventDefault();
            performSearch2();
        }
    });
});

function bindLeadForm(formSelector, config) {
    var $form = $(formSelector);
    if (!$form.length) {
        return;
    }

    $form.on('submit', function (event) {
        event.preventDefault();

        var name = $(config.name).val();
        var email = $(config.email).val();
        var phone = $(config.phone).val();

        if (!name || !email || !phone) {
            alert('Please fill in all required fields.');
            return;
        }

        var data = { name: name, email: email, phone: phone };
        if (config.service) {
            var service = $(config.service).val();
            if (!service) {
                alert('Please select a requested service.');
                return;
            }
            data.requested_service = service;
        }
        if (config.extra) {
            data.trademark_serial = $(config.extra).val();
        }
        if (config.message) {
            data.message = $(config.message).val();
        }

        tvsSubmitForm(config.formType, data, { submitButton: config.submit });
    });
}

$(document).ready(function () {
    bindLeadForm('#popup_form', {
        formType: 'Popup Form',
        name: '#name',
        email: '#email',
        phone: '#phoneNum2',
        extra: '#rjname',
        service: '#popup_service',
        submit: '#popup_submit'
    });

    bindLeadForm('#contact_us', {
        formType: 'Contact Us Form',
        name: '#floatingName',
        email: '#floatingEmail',
        phone: '#floatingPhone',
        message: '#floatingTextarea2',
        extra: '#floatingSerial',
        service: '#floatingService',
        submit: '.contact_submit'
    });
});

