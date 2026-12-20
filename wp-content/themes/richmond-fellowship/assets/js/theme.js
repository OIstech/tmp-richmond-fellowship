/* Richmond Fellowship theme: wish-wall stars, share-a-note dialog and audio story cards. */
(function () {
	'use strict';

	/* ---- 同路人寄語牆: click a star to read the full note on a flipped card ---- */
	var wishDialog = document.getElementById('wish-dialog');
	if (wishDialog) {
		var wishMessage = wishDialog.querySelector('[data-rf-wish-message]');
		var wishName = wishDialog.querySelector('[data-rf-wish-name]');
		document.querySelectorAll('[data-rf-wish]').forEach(function (star) {
			star.addEventListener('click', function () {
				wishMessage.textContent = star.dataset.message || '';
				wishName.textContent = star.dataset.name ? '— ' + star.dataset.name : '';
				wishDialog.style.setProperty('--c', star.style.getPropertyValue('--c'));
				wishDialog.showModal(); // returns focus to the star when it closes
			});
		});
		wishDialog.querySelector('[data-rf-wish-close]').addEventListener('click', function () { wishDialog.close(); });
		// Close when clicking the backdrop (outside the card), not the card itself.
		wishDialog.addEventListener('click', function (e) {
			var r = wishDialog.getBoundingClientRect();
			if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) wishDialog.close();
		});
	}

	/* ---- 分享故事 dialog ---- */
	var dialog = document.getElementById('story-dialog');
	var form = document.getElementById('story-form');

	if (dialog && form) {
		var fields = document.getElementById('story-fields');
		var thanks = document.getElementById('story-thanks');
		var count = document.getElementById('story-count');
		var error = document.getElementById('story-error');
		var submit = form.querySelector('button[type="submit"]');

		var showError = function (text) {
			error.textContent = text || '';
			error.classList.toggle('hidden', !text);
		};

		document.querySelectorAll('[data-rf-story-open]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				fields.classList.remove('hidden');
				thanks.classList.add('hidden');
				showError('');
				dialog.showModal();
			});
		});
		document.querySelectorAll('[data-rf-story-close]').forEach(function (btn) {
			btn.addEventListener('click', function () { dialog.close(); });
		});
		// Close when clicking the backdrop.
		dialog.addEventListener('click', function (e) {
			if (e.target === dialog) dialog.close();
		});

		form.message.addEventListener('input', function () {
			count.textContent = form.message.value.length + ' / ' + form.message.maxLength;
		});

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			var name = form.name.value.trim();
			var message = form.message.value.trim();
			if (!name || !message) return;

			submit.disabled = true;
			showError('');
			fetch(window.rfTheme.wishEndpoint, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({ name: name, message: message, website: form.website.value })
			})
				.then(function (res) {
					return res.json().catch(function () { return {}; }).then(function (data) {
						if (!res.ok) throw new Error(data.message || '');
					});
				})
				.then(function () {
					form.reset();
					count.textContent = '0 / ' + form.message.maxLength;
					fields.classList.add('hidden');
					thanks.classList.remove('hidden');
				})
				.catch(function (err) {
					showError(err.message || '暫時未能送出，請稍後再試。');
				})
				.then(function () { submit.disabled = false; });
		});
	}

	/* ---- Audio story cards ---- */
	var clock = function (seconds) {
		if (!isFinite(seconds)) return '--:--';
		var m = Math.floor(seconds / 60);
		var s = Math.floor(seconds % 60);
		return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
	};

	document.querySelectorAll('[data-rf-audio]').forEach(function (card) {
		var audio = card.querySelector('audio');
		var toggle = card.querySelector('[data-rf-audio-toggle]');
		var icon = toggle.querySelector('.material-symbols-outlined');
		var progress = card.querySelector('[data-rf-audio-progress]');
		var time = card.querySelector('[data-rf-audio-time]');
		var duration = card.querySelector('[data-rf-audio-duration]');

		toggle.addEventListener('click', function () {
			if (audio.paused) {
				// Only one story plays at a time.
				document.querySelectorAll('[data-rf-audio] audio').forEach(function (other) {
					if (other !== audio) other.pause();
				});
				audio.play().catch(function () { icon.textContent = 'play_arrow'; });
			} else {
				audio.pause();
			}
		});
		audio.addEventListener('play', function () { icon.textContent = 'pause'; });
		audio.addEventListener('pause', function () { icon.textContent = 'play_arrow'; });
		audio.addEventListener('ended', function () { icon.textContent = 'play_arrow'; });
		audio.addEventListener('loadedmetadata', function () { duration.textContent = clock(audio.duration); });
		audio.addEventListener('timeupdate', function () {
			time.textContent = clock(audio.currentTime);
			if (audio.duration) progress.style.width = (audio.currentTime / audio.duration) * 100 + '%';
		});
	});
})();

/* Header search: the icon opens a short search box; a second click searches (or closes when empty). */
(function () {
	'use strict';
	var form = document.querySelector('[data-rf-search]');
	if (!form) return;
	var input = form.querySelector('[data-rf-search-input]');
	var toggle = form.querySelector('[data-rf-search-toggle]');
	var closed = ['w-0', 'opacity-0', 'pointer-events-none'];
	// Phones: a full-width bar under the header. Larger screens: slides open next to the icon.
	var opened = ['md:w-64', 'opacity-100', 'max-md:fixed', 'max-md:inset-x-4', 'max-md:top-[5.5rem]', 'max-md:w-auto', 'max-md:h-12'];
	var isOpen = function () { return toggle.getAttribute('aria-expanded') === 'true'; };

	var open = function () {
		closed.forEach(function (c) { input.classList.remove(c); });
		opened.forEach(function (c) { input.classList.add(c); });
		input.tabIndex = 0;
		toggle.setAttribute('aria-expanded', 'true');
		toggle.setAttribute('aria-label', '送出搜尋');
		input.focus();
	};
	var close = function () {
		opened.forEach(function (c) { input.classList.remove(c); });
		closed.forEach(function (c) { input.classList.add(c); });
		input.tabIndex = -1;
		toggle.setAttribute('aria-expanded', 'false');
		toggle.setAttribute('aria-label', '搜尋');
	};

	toggle.addEventListener('click', function () {
		if (!isOpen()) return open();
		if (input.value.trim()) return form.submit();
		close();
	});
	form.addEventListener('submit', function (e) {
		if (!input.value.trim()) { e.preventDefault(); close(); }
	});
	input.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') { close(); toggle.focus(); }
	});
	document.addEventListener('click', function (e) {
		if (isOpen() && !form.contains(e.target) && !input.value.trim()) close();
	});
})();

/* Mobile menu: the ☰ button opens a panel under the header. */
(function () {
	'use strict';
	var toggle = document.querySelector('[data-rf-menu-toggle]');
	var menu = document.querySelector('[data-rf-menu]');
	if (!toggle || !menu) return;
	var icon = toggle.querySelector('.material-symbols-outlined');

	var set = function (open) {
		menu.classList.toggle('hidden', !open);
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		toggle.setAttribute('aria-label', open ? '關閉選單' : '開啟選單');
		icon.textContent = open ? 'close' : 'menu';
	};

	toggle.addEventListener('click', function () { set(menu.classList.contains('hidden')); });
	// Close after choosing a link (also for same-page links such as #wishes), on Esc, and when the screen gets wide.
	menu.addEventListener('click', function (e) { if (e.target.closest('a')) set(false); });
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && !menu.classList.contains('hidden')) { set(false); toggle.focus(); }
	});
	window.matchMedia('(min-width: 1024px)').addEventListener('change', function (e) { if (e.matches) set(false); });
})();
