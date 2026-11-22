(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    var rules = {
        name: [/^[\p{L}\-\. ]{2,50}$/u, 'Зөвхөн үсэг, 2-50 тэмдэгт.'],
        regno: [/^[А-ЯЁӨҮа-яёөү]{2}\d{8}$/u, '2 үсэг, 8 тоо (УБ99010112).'],
        phone: [/^[6-9]\d{7}$/, '8 оронтой, 6-9-өөр эхэлнэ.'],
        email: [/^[^\s@]+@[^\s@]+\.[^\s@]+$/, 'И-мэйл хаяг буруу байна.'],
        password: [/^(?=.*[A-Za-z])(?=.*\d).{8,}$/, '8+ тэмдэгт, үсэг ба тоо орно.'],
        isbn: [/^(\d{9}[\dX]|\d{13})$/, 'ISBN 10 эсвэл 13 оронтой.']
    };

    function showError(input, message) {
        var label = input.closest('label') || input.parentNode;
        var box = label.querySelector('.js-error');
        if (!box) {
            box = document.createElement('small');
            box.className = 'error-text js-error';
            label.appendChild(box);
        }
        var changed = box.textContent !== message;
        box.textContent = message;
        box.title = message;
        box.hidden = !message;
        if (message && changed) {
            box.classList.remove('pop');
            void box.offsetWidth;
            box.classList.add('pop');
        }
        input.classList.toggle('invalid', !!message);
    }

    function checkInput(input) {
        var value = input.value.trim();
        var rule = input.dataset.rule || '';
        var message = '';
        if (input.required && value === '') {
            message = 'Энэ талбарыг бөглөнө үү.';
        } else if (value !== '' && rule.indexOf('same:') === 0) {
            var other = input.form.elements[rule.slice(5)];
            if (other && other.value !== input.value) message = 'Нууц үг таарахгүй байна.';
        } else if (value !== '' && rules[rule]) {
            var test = rule === 'isbn' ? value.replace(/-/g, '') : value;
            if (!rules[rule][0].test(test)) message = rules[rule][1];
        } else if (value !== '' && input.minLength > 0 && value.length < input.minLength) {
            message = 'Дор хаяж ' + input.minLength + ' тэмдэгт.';
        } else if (value !== '' && input.type === 'number') {
            var n = Number(value);
            if (!Number.isInteger(n) || (input.min !== '' && n < Number(input.min)) || (input.max !== '' && n > Number(input.max))) {
                message = input.min + '-' + input.max + ' хооронд.';
            }
        }
        showError(input, message);
        return message === '';
    }

    document.querySelectorAll('form.js-validate').forEach(function (form) {
        var fields = form.querySelectorAll('input:not([type=hidden]), textarea, select');
        fields.forEach(function (input) {
            input.addEventListener('blur', function () { checkInput(input); });
        });
        form.addEventListener('submit', function (ev) {
            var ok = true;
            fields.forEach(function (input) { if (!checkInput(input)) ok = false; });
            if (!ok) {
                ev.preventDefault();
                form.classList.remove('shake');
                void form.offsetWidth;
                form.classList.add('shake');
                var bad = form.querySelector('.invalid');
                if (bad) bad.focus();
            }
        });
    });

    var coverInput = document.getElementById('cover-input');
    if (coverInput) {
        coverInput.addEventListener('change', function () {
            var file = coverInput.files[0];
            var box = document.getElementById('cover-preview');
            var msg = '';
            if (file && ['image/jpeg', 'image/png'].indexOf(file.type) === -1) msg = 'Зөвхөн JPG эсвэл PNG зураг оруулна.';
            else if (file && file.size > 2 * 1024 * 1024) msg = 'Зургийн хэмжээ 2MB-аас ихгүй байна.';
            showError(coverInput, msg);
            if (msg) { coverInput.value = ''; return; }
            if (!file) return;
            var img = document.createElement('img');
            img.alt = 'Шинэ хавтас';
            img.src = URL.createObjectURL(file);
            box.innerHTML = '';
            box.appendChild(img);
        });
    }

    document.querySelectorAll('.chip[data-amount]').forEach(function (chip) {
        chip.addEventListener('click', function () {
            var input = document.getElementById('topup-amount');
            input.value = chip.dataset.amount;
            showError(input, '');
            document.querySelectorAll('.chip').forEach(function (c) { c.classList.toggle('is-on', c === chip); });
        });
    });

    function placeIndicator(el, target, instant) {
        if (!target) {
            el.style.opacity = '0';
            return;
        }
        if (instant) el.classList.add('no-anim');
        el.style.width = target.offsetWidth + 'px';
        el.style.transform = 'translateX(' + target.offsetLeft + 'px)';
        el.style.opacity = '1';
        if (instant) {
            void el.offsetWidth;
            el.classList.remove('no-anim');
        }
    }

    var nav = document.getElementById('main-nav');
    if (nav) {
        var ink = nav.querySelector('.nav-ink');
        var active = nav.querySelector('a.active');
        var saved = null;
        try { saved = JSON.parse(sessionStorage.getItem('navInk') || 'null'); } catch (e) {}
        if (saved && active && !reduceMotion) {
            ink.classList.add('no-anim');
            ink.style.width = saved.w + 'px';
            ink.style.transform = 'translateX(' + saved.x + 'px)';
            ink.style.opacity = '1';
            void ink.offsetWidth;
            ink.classList.remove('no-anim');
            requestAnimationFrame(function () { placeIndicator(ink, active); });
        } else {
            placeIndicator(ink, active, true);
        }
        var remember = function () {
            if (!active) return;
            try { sessionStorage.setItem('navInk', JSON.stringify({ x: active.offsetLeft, w: active.offsetWidth })); } catch (e) {}
        };
        remember();
        nav.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('mouseenter', function () { placeIndicator(ink, a); ink.classList.toggle('is-hover', a !== active); });
            a.addEventListener('click', function () {
                try { sessionStorage.setItem('navInk', JSON.stringify({ x: a.offsetLeft, w: a.offsetWidth })); } catch (e) {}
            });
        });
        nav.addEventListener('mouseleave', function () { placeIndicator(ink, active); ink.classList.remove('is-hover'); });
        window.addEventListener('resize', function () { placeIndicator(ink, active, true); });
    }

    document.querySelectorAll('[data-tabs]').forEach(function (tabs) {
        var pill = tabs.querySelector('.tabs-pill');
        var links = tabs.querySelectorAll('a');
        var current = tabs.querySelector('a.active');
        placeIndicator(pill, current, true);
        tabs.classList.add('is-ready');
        var form = tabs.parentNode.querySelector('form');
        var title = document.getElementById('login-title');
        links.forEach(function (a) {
            a.addEventListener('click', function (ev) {
                if (!a.dataset.as || !form) return;
                ev.preventDefault();
                if (a === current) return;
                var forward = Array.prototype.indexOf.call(links, a) > Array.prototype.indexOf.call(links, current);
                current.classList.remove('active');
                a.classList.add('active');
                current = a;
                placeIndicator(pill, a);
                form.elements.as.value = a.dataset.as;
                var areas = tabs.parentNode.querySelectorAll('.swap-area');
                var outCls = forward ? 'out-left' : 'out-right';
                var inCls = forward ? 'out-right' : 'out-left';
                areas.forEach(function (el) { el.classList.add(outCls); });
                setTimeout(function () {
                    title.textContent = a.dataset.title;
                    areas.forEach(function (el) {
                        el.classList.add('no-anim');
                        el.classList.remove(outCls);
                        el.classList.add(inCls);
                        void el.offsetWidth;
                        el.classList.remove('no-anim');
                        el.classList.remove(inCls);
                    });
                }, reduceMotion ? 0 : 220);
                tabs.parentNode.querySelectorAll('.member-only').forEach(function (el) {
                    el.classList.toggle('is-off', a.dataset.as !== 'member');
                });
                var err = tabs.parentNode.querySelector('.flash-error');
                if (err) err.remove();
                history.replaceState(null, '', a.href);
                form.elements.email.focus();
            });
        });
        window.addEventListener('resize', function () { placeIndicator(pill, current, true); });
    });

    function countUp(el) {
        var target = parseInt(el.dataset.count, 10);
        if (isNaN(target) || reduceMotion || Math.abs(target) < 2) return;
        var suffix = el.dataset.suffix || '';
        var start = null;
        var dur = Math.min(900, 300 + Math.abs(target) / 80);
        var fmt = function (n) { return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',') + suffix; };
        var step = function (t) {
            if (start === null) start = t;
            var p = Math.min(1, (t - start) / dur);
            var eased = 1 - Math.pow(1 - p, 3);
            el.textContent = fmt(Math.round(target * eased));
            if (p < 1) requestAnimationFrame(step);
        };
        el.textContent = fmt(0);
        requestAnimationFrame(step);
    }
    document.querySelectorAll('[data-count]').forEach(countUp);

    function stagger(container) {
        if (reduceMotion) return;
        container.querySelectorAll('.book-card').forEach(function (card, i) {
            card.style.animationDelay = Math.min(i * 35, 400) + 'ms';
            card.classList.add('enter');
        });
    }

    var results = document.getElementById('results');
    var searchForm = document.getElementById('search-form');
    if (results && searchForm) {
        stagger(results);
        var timer = null;
        var controller = null;
        var countEl = document.getElementById('search-count');
        var run = function () {
            var params = new URLSearchParams(new FormData(searchForm));
            params.delete('r');
            if (controller) controller.abort();
            controller = new AbortController();
            results.classList.add('is-loading');
            fetch(results.dataset.url + '&' + params.toString(), { signal: controller.signal })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    results.innerHTML = data.html;
                    results.classList.remove('is-loading');
                    stagger(results);
                    if (countEl.textContent !== String(data.count)) {
                        countEl.textContent = data.count;
                        countEl.classList.remove('bump');
                        void countEl.offsetWidth;
                        countEl.classList.add('bump');
                    }
                    document.getElementById('search-source').textContent = data.source;
                    history.replaceState(null, '', 'index.php?r=home&' + params.toString());
                })
                .catch(function (err) {
                    if (err.name !== 'AbortError') results.classList.remove('is-loading');
                });
        };
        document.getElementById('search-q').addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(run, 300);
        });
        document.getElementById('search-field').addEventListener('change', run);
        searchForm.addEventListener('submit', function (ev) { ev.preventDefault(); run(); });
    }

    var bellBtn = document.getElementById('bell-btn');
    var bellList = document.getElementById('bell-list');
    var bellCount = document.getElementById('bell-count');
    var unread = 0;
    if (bellBtn) {
        bellBtn.addEventListener('click', function () {
            bellList.classList.toggle('open');
            unread = 0;
            bellCount.hidden = true;
            if ('Notification' in window && Notification.permission === 'default') {
                Notification.requestPermission();
            }
        });
        document.addEventListener('click', function (ev) {
            if (!document.getElementById('bell').contains(ev.target)) bellList.classList.remove('open');
        });
        document.addEventListener('keydown', function (ev) {
            if (ev.key === 'Escape') bellList.classList.remove('open');
        });
    }

    function toast(item) {
        var box = document.getElementById('toasts');
        var el = document.createElement('a');
        el.className = 'toast';
        el.href = item.link || '#';
        var msg = document.createElement('span');
        msg.textContent = item.message;
        var time = document.createElement('small');
        time.textContent = item.time;
        var bar = document.createElement('i');
        bar.className = 'toast-bar';
        el.appendChild(msg);
        el.appendChild(time);
        el.appendChild(bar);
        box.appendChild(el);
        setTimeout(function () { el.classList.add('hide'); }, 7000);
        setTimeout(function () { el.remove(); }, 7600);
    }

    function addToBell(item) {
        var empty = bellList.querySelector('.empty-note');
        if (empty) empty.remove();
        var a = document.createElement('a');
        a.href = item.link || '#';
        a.className = 'is-new';
        var s = document.createElement('span');
        s.textContent = item.message;
        var t = document.createElement('small');
        t.textContent = 'Дөнгөж сая ' + item.time;
        a.appendChild(s);
        a.appendChild(t);
        bellList.insertBefore(a, bellList.firstChild);
        unread++;
        bellCount.textContent = unread;
        bellCount.hidden = false;
        bellCount.classList.remove('bump');
        void bellCount.offsetWidth;
        bellCount.classList.add('bump');
        bellBtn.classList.remove('ring');
        void bellBtn.offsetWidth;
        bellBtn.classList.add('ring');
    }

    var notifyUrl = document.body.dataset.notify;
    if (notifyUrl && 'EventSource' in window) {
        var source = new EventSource(notifyUrl);
        source.onmessage = function (ev) {
            var item = JSON.parse(ev.data);
            toast(item);
            addToBell(item);
            if ('Notification' in window && Notification.permission === 'granted' && document.hidden) {
                new Notification('Онлайн номын сан', { body: item.message });
            }
        };
    }
})();
