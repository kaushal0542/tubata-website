document.addEventListener('DOMContentLoaded', function () {
    const slider = document.getElementById('menuSlider');
    const track = document.getElementById('menuSliderTrack');
    const slides = track ? Array.from(track.querySelectorAll('.menu-slide')) : [];
    const prev = document.getElementById('menuPrev');
    const next = document.getElementById('menuNext');
    const currentTop = document.getElementById('menuCurrentPage');
    const currentBottom = document.getElementById('menuCurrentPageBottom');
    const progress = document.getElementById('menuSliderProgress');
    const playButton = document.getElementById('menuAutoPlay');

    if (!slider || !track || !slides.length) return;

    let current = 0;
    let timer = null;
    let isPlaying = true;
    let startX = 0;
    let pointerDown = false;

    function updateSlider(nextIndex, animate = true) {
        current = (nextIndex + slides.length) % slides.length;
        track.style.transition = animate ? 'transform 650ms cubic-bezier(.22,.61,.36,1)' : 'none';
        track.style.transform = 'translate3d(-' + (current * 100) + '%, 0, 0)';

        slides.forEach(function (slide, i) {
            slide.classList.toggle('active', i === current);
        });

        if (currentTop) currentTop.textContent = String(current + 1);
        if (currentBottom) currentBottom.textContent = String(current + 1);
        if (progress) progress.style.width = (((current + 1) / slides.length) * 100) + '%';
    }

    function goNext() { updateSlider(current + 1, true); }
    function goPrev() { updateSlider(current - 1, true); }

    function stopAutoPlay() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    function startAutoPlay() {
        stopAutoPlay();
        if (!isPlaying) return;
        timer = setInterval(goNext, 5000);
    }

    function setPlaying(value) {
        isPlaying = value;
        if (playButton) {
            playButton.innerHTML = isPlaying
                ? '<i class="fa-solid fa-pause" aria-hidden="true"></i>'
                : '<i class="fa-solid fa-play" aria-hidden="true"></i>';
            playButton.setAttribute('aria-label', isPlaying ? 'Pause menu animation' : 'Play menu animation');
            playButton.setAttribute('aria-pressed', String(isPlaying));
        }
        if (isPlaying) startAutoPlay();
        else stopAutoPlay();
    }

    // Explicit button handlers: arrows always work and stop autoplay.
    if (prev) prev.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        goPrev();
        setPlaying(false);
    });

    if (next) next.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        goNext();
        setPlaying(false);
    });

    if (playButton) playButton.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        setPlaying(!isPlaying);
    });

    // Pause while the pointer is over the menu, resume when it leaves.
    slider.addEventListener('mouseenter', stopAutoPlay);
    slider.addEventListener('mouseleave', function () {
        if (isPlaying) startAutoPlay();
    });

    // Touch swipe.
    slider.addEventListener('touchstart', function (e) {
        if (!e.changedTouches.length) return;
        startX = e.changedTouches[0].clientX;
        stopAutoPlay();
    }, { passive: true });

    slider.addEventListener('touchend', function (e) {
        if (!e.changedTouches.length) return;
        const dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 45) {
            dx < 0 ? goNext() : goPrev();
            setPlaying(false);
        } else if (isPlaying) {
            startAutoPlay();
        }
    }, { passive: true });

    // Mouse / pointer drag.
    slider.addEventListener('pointerdown', function (e) {
        if (e.pointerType === 'mouse' && e.button !== 0) return;
        if (e.target.closest('button, a')) return;
        pointerDown = true;
        startX = e.clientX;
        stopAutoPlay();
        try { slider.setPointerCapture(e.pointerId); } catch (_) {}
        track.classList.add('is-dragging');
    });

    slider.addEventListener('pointerup', function (e) {
        if (!pointerDown) return;
        pointerDown = false;
        track.classList.remove('is-dragging');
        const dx = e.clientX - startX;
        if (Math.abs(dx) > 50) {
            dx < 0 ? goNext() : goPrev();
            setPlaying(false);
        } else if (isPlaying) {
            startAutoPlay();
        }
    });

    slider.addEventListener('pointercancel', function () {
        pointerDown = false;
        track.classList.remove('is-dragging');
        if (isPlaying) startAutoPlay();
    });

    document.addEventListener('keydown', function (e) {
        if (!slider.matches(':hover') && document.activeElement !== prev && document.activeElement !== next) return;
        if (e.key === 'ArrowRight') {
            e.preventDefault();
            goNext();
            setPlaying(false);
        } else if (e.key === 'ArrowLeft') {
            e.preventDefault();
            goPrev();
            setPlaying(false);
        }
    });

    updateSlider(0, false);
    setPlaying(true);
});
