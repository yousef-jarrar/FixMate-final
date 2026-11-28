 
function markActiveLinks() {
    var current = window.location.pathname.replace(/\/+$/, '').toLowerCase() || '/';

    document.querySelectorAll('.navlinks a, .sidebar a').forEach(function (link) {
        if (link.closest('[data-sidebar-current]')) return;
        var url = new URL(link.href, window.location.origin);

        if (url.origin !== window.location.origin || url.hash) {
            link.classList.remove('is-active');
            return;
        }

        var path = url.pathname.replace(/\/+$/, '').toLowerCase() || '/';
        var isActive = path === '/'
            ? current === '/'
            : current === path || current.indexOf(path + '/') === 0;

        link.classList.toggle('is-active', isActive);

        if (isActive) {
            link.setAttribute('aria-current', 'page');
        } else {
            link.removeAttribute('aria-current');
        }
    });
}

 
 
function bookingUiText(arabic, english) {
    return document.documentElement.lang === 'en' ? english : arabic;
}

document.querySelectorAll('[data-slot-time-input]').forEach(function (time) {
    var picker = time.closest('[data-slot-picker]');
    var slot = picker.querySelector('[data-slot-value]');
    var help = picker.querySelector('[data-slot-time-help]');
    var date;
    var options = [];

    function validateTime() {
        var range = options.find(function (option) {
            return option.from <= time.value && time.value <= option.to;
        });
        slot.value = range ? [date, time.value, range.window].join('|') : '';
        time.setCustomValidity(time.value && !slot.value
            ? bookingUiText('الوقت غير متاح. اختر ساعة أخرى.', 'That time is unavailable. Choose another time.')
            : '');
    }

    function updateDay() {
        var day = picker.querySelector('[data-slot-day]:checked');
        date = day ? day.dataset.slotDate : '';
        options = day ? JSON.parse(day.dataset.slotOptions) : [];
        time.disabled = !day;
        var periods = options.map(function (option) {
            return option.from === option.to ? option.from : option.from + bookingUiText(' إلى ', ' to ') + option.to;
        });
        help.textContent = periods.length
            ? bookingUiText('أوقات البدء المتاحة: ', 'Available start times: ')
                + periods.join(bookingUiText('، ', ', ')) + bookingUiText(' (بتوقيت الأردن).', ' (Jordan time).')
            : bookingUiText('اختر يومًا من التقويم لإدخال الساعة.', 'Select a date to enter the start time.');
        validateTime();
    }

    picker.addEventListener('change', function (event) {
        if (!event.target.matches('[data-slot-day]')) return;
        time.value = '';
        updateDay();
    });
    time.addEventListener('input', validateTime);
    time.addEventListener('change', validateTime);
    window.addEventListener('pageshow', updateDay);
    updateDay();
});

 
document.querySelectorAll('[data-visit-picker]').forEach(function (picker) {
    var latitude = picker.querySelector('[name="visit_latitude"]');
    var longitude = picker.querySelector('[name="visit_longitude"]');
    var status = picker.querySelector('[data-visit-status]');
    var map;
    var marker;

    function selectPoint(point) {
        latitude.value = point.lat.toFixed(6);
        longitude.value = point.lng.toFixed(6);
        if (map) {
            if (marker) marker.setLatLng(point);
            else marker = L.marker(point).addTo(map);
        }
        status.textContent = bookingUiText('تم تحديد موقع الزيارة.', 'Visit location selected.');
    }

    picker.addEventListener('toggle', function () {
        if (!picker.open) return;
        if (map) {
            map.invalidateSize();
            return;
        }
        if (!window.L) {
            status.textContent = bookingUiText('الخريطة غير متاحة حاليًا. يمكنك كتابة المنطقة ووصف الوصول.', 'The map is unavailable. You can still choose an area and add arrival directions.');
            return;
        }
        var hasPoint = latitude.value && longitude.value;
        var point = hasPoint ? L.latLng(Number(latitude.value), Number(longitude.value)) : L.latLng(31.95, 35.93);
        map = L.map(picker.querySelector('[data-visit-map]'), { scrollWheelZoom: false }).setView(point, hasPoint ? 16 : 11);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            referrerPolicy: 'strict-origin-when-cross-origin',
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        map.on('click', function (event) { selectPoint(event.latlng.wrap()); });
        if (hasPoint) selectPoint(point);
    });

    picker.querySelector('[data-visit-current]').addEventListener('click', function () {
        if (!navigator.geolocation) {
            status.textContent = bookingUiText('تحديد موقع الجهاز غير متاح. حدّد الموقع يدويًا على الخريطة.', 'Device location is unavailable. Pick a point on the map.');
            return;
        }
        status.textContent = bookingUiText('جارٍ تحديد موقعك…', 'Locating you…');
        navigator.geolocation.getCurrentPosition(function (position) {
            var point = { lat: position.coords.latitude, lng: position.coords.longitude };
            selectPoint(point);
            if (map) map.setView(point, 16);
        }, function () {
            status.textContent = bookingUiText('تعذّر تحديد موقعك. اختر النقطة على الخريطة.', 'Could not find your location. Pick a point on the map.');
        }, { timeout: 10000 });
    });
    picker.querySelector('[data-visit-clear]').addEventListener('click', function () {
        latitude.value = '';
        longitude.value = '';
        if (marker) marker.remove();
        marker = null;
        status.textContent = bookingUiText('تمت إزالة موقع الزيارة.', 'Visit location cleared.');
    });
});

document.querySelectorAll('[data-coverage-picker]').forEach(function (picker) {
    const search = picker.querySelector('[data-coverage-search]');
    const count = picker.querySelector('[data-coverage-count]');
    const empty = picker.querySelector('[data-coverage-empty]');
    const groups = Array.from(picker.querySelectorAll('[data-coverage-group]'));
    const normalize = (value) => value.toLowerCase().trim()
        .replace(/[\u064B-\u065F\u0670]/g, '')
        .replace(/[أإآ]/g, 'ا')
        .replace(/[^\p{L}\p{N}]+/gu, ' ');

    search.addEventListener('input', function () {
        const words = normalize(search.value).split(' ').filter(Boolean);
        groups.forEach(function (group) {
            const options = Array.from(group.querySelectorAll('[data-coverage-option]'));
            options.forEach(function (option) {
                const terms = normalize(option.dataset.search);
                option.hidden = !words.every((word) => terms.includes(word));
            });
            group.hidden = options.every((option) => option.hidden);
        });
        empty.hidden = groups.some((group) => !group.hidden);
    });
    picker.addEventListener('change', function () {
        count.textContent = count.dataset.label + ' (' + picker.querySelectorAll('input[type="checkbox"]:checked').length + ')';
    });
    search.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') event.preventDefault();
    });
});

var heroTimer = null;
var initializedHero = null;

function startHeroSlider() {
    var slider = document.querySelector('[data-hero-slider]');

    if (!slider || slider === initializedHero) {
        return;
    }

    var slides = slider.querySelectorAll('.hero-slide');
    var dots = slider.querySelectorAll('[data-hero-dot]');
    var label = slider.querySelector('[data-hero-label]');
    if (slides.length < 2) {
        return;
    }

    clearInterval(heroTimer);
    initializedHero = slider;
    var current = Math.max(0, Array.from(slides).findIndex(function (slide) {
        return slide.classList.contains('is-active');
    }));
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function show(index) {
        current = (index + slides.length) % slides.length;

        slides.forEach(function (slide, i) {
            slide.classList.toggle('is-active', i === current);
        });

        if (label) {
            label.textContent = slides[current].dataset.label;
        }

        dots.forEach(function (dot, i) {
            dot.classList.toggle('is-active', i === current);
        });
    }

    function play() {
        clearInterval(heroTimer);

        if (!reduceMotion) {
            heroTimer = setInterval(function () {
                show(current + 1);
            }, 5000);
        }
    }

    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            show(Number(dot.dataset.heroDot));
            play();
        });
    });

     
    var controls = slider.querySelector('.hero-controls') || slider;

    controls.addEventListener('mouseenter', function () {
        clearInterval(heroTimer);
    });

    controls.addEventListener('mouseleave', play);

    play();
}

document.addEventListener('DOMContentLoaded', startHeroSlider);
document.addEventListener('turbo:load', startHeroSlider);
document.addEventListener('turbo:before-render', function () {
    clearInterval(heroTimer);
    initializedHero = null;
});

 
 
function setTopbarHeight() {
    var topbar = document.querySelector('.topbar');

    if (topbar) {
        document.documentElement.style.setProperty('--topbar-h', topbar.getBoundingClientRect().height + 'px');
    }
}

document.addEventListener('DOMContentLoaded', setTopbarHeight);
document.addEventListener('turbo:load', setTopbarHeight);
window.addEventListener('resize', setTopbarHeight);

function positionAccountMenu(dropdown) {
    if (!dropdown || !window.matchMedia('(max-width: 760px)').matches) {
        return;
    }

    var header = dropdown.closest('.topbar');
    var trigger = dropdown.querySelector('summary');
    var menu = dropdown.querySelector('.account-menu');
    if (!header || !trigger || !menu) {
        return;
    }

    var headerBounds = header.getBoundingClientRect();
    var triggerBounds = trigger.getBoundingClientRect();
    var width = menu.offsetWidth;
    var left = triggerBounds.left - headerBounds.left + (triggerBounds.width - width) / 2;
    dropdown.style.setProperty('--account-menu-left', Math.max(12, Math.min(left, headerBounds.width - width - 12)) + 'px');
}

document.addEventListener('toggle', function (event) {
    if (event.target.matches('.account-dropdown[open]')) {
        positionAccountMenu(event.target);
    }
}, true);
window.addEventListener('resize', function () {
    positionAccountMenu(document.querySelector('.account-dropdown[open]'));
});

 
 
 
var sidebarFrame = null;

function fitAdminSidebar() {
    sidebarFrame = null;

    var sidebar = document.querySelector('.admin-sidebar');

    if (!sidebar || getComputedStyle(sidebar).position !== 'sticky') {
        return;
    }

    var gap = 16;
    var topbar = document.querySelector('.topbar');
    var footer = document.querySelector('.footer');
    var top = (topbar ? topbar.getBoundingClientRect().height : 73) + gap;
    var bottom = window.innerHeight - gap;

    if (footer) {
        bottom = Math.min(bottom, footer.getBoundingClientRect().top - gap);
    }

    sidebar.style.height = Math.max(180, bottom - top) + 'px';
}

function requestFitAdminSidebar() {
    if (!sidebarFrame) {
        sidebarFrame = window.requestAnimationFrame(fitAdminSidebar);
    }
}

window.addEventListener('scroll', requestFitAdminSidebar, { passive: true });
window.addEventListener('resize', requestFitAdminSidebar);
document.addEventListener('DOMContentLoaded', fitAdminSidebar);
document.addEventListener('turbo:load', fitAdminSidebar);

 
function revealActiveSidebarLink() {
    markActiveLinks();

    var sidebar = document.querySelector('.admin-sidebar');
    var active = sidebar && sidebar.querySelector('a.is-active');

     
    if (active && active.offsetTop + active.offsetHeight > sidebar.clientHeight) {
        sidebar.scrollTop = active.offsetTop - sidebar.clientHeight / 2;
    }
}

document.addEventListener('DOMContentLoaded', function () {
    markActiveLinks();
    revealActiveSidebarLink();
});
document.addEventListener('turbo:load', revealActiveSidebarLink);

document.addEventListener('DOMContentLoaded', markActiveLinks);
document.addEventListener('turbo:load', markActiveLinks);
