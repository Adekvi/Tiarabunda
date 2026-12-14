window.SiteApp?.register("popup", () => {
    const popup = document.getElementById("welcome-popup");
    if (!popup) return;
    const slider = popup.querySelector("[data-wpop-slider]");
    const track = popup.querySelector("[data-wpop-track]");
    const slides = Array.from(popup.querySelectorAll("[data-wpop-slide]"));
    const dots = Array.from(popup.querySelectorAll("[data-wpop-go]"));
    const prevBtn = popup.querySelector("[data-wpop-prev]");
    const nextBtn = popup.querySelector("[data-wpop-next]");
    const counterEl = popup.querySelector("[data-wpop-counter]");
    const lightbox = document.getElementById("wpop-lightbox");
    const lightboxImg = document.getElementById("wpop-lightbox-img");
    const lightboxCaption = document.getElementById("wpop-lightbox-caption");
    const SESSION_KEY = "wpop_dismissed_v1";
    let currentIndex = 0;
    let closeTimer = null;
    let lightboxTimer = null;
    let parallaxRaf = null;
    let lastFocusedEl = null;

    // Parallax terpadu pada root .wpop (--mx, --my dipakai oleh backdrop luar & grid dialog dalam)
    if (window.matchMedia("(pointer: fine)").matches) {
        popup.addEventListener("mousemove", (e) => {
            if (popup.hidden || popup.classList.contains("is-closing")) return;
            if (parallaxRaf) return;

            parallaxRaf = window.requestAnimationFrame(() => {
                const nx = (e.clientX / window.innerWidth - 0.5) * 28;
                const ny = (e.clientY / window.innerHeight - 0.5) * 24;
                popup.style.setProperty("--mx", `${nx.toFixed(1)}px`);
                popup.style.setProperty("--my", `${ny.toFixed(1)}px`);
                parallaxRaf = null;
            });
        });
    }

    // Fallback otomatis jika gambar brosur gagal dimuat
    popup.querySelectorAll('img[data-onerror="hide-parent"]').forEach((img) => {
        const handleBrokenImage = () => {
            const mediaWrapper = img.closest(".wpop__slide-media");
            const grid = img.closest(".wpop__slide-grid");
            if (mediaWrapper) mediaWrapper.hidden = true;
            if (grid) grid.classList.remove("has-media");
        };

        if (img.complete && img.naturalWidth === 0 && img.getAttribute("src")) {
            handleBrokenImage();
        } else {
            img.addEventListener("error", handleBrokenImage, { once: true });
        }
    });

    function goToSlide(targetIndex) {
        const total = slides.length;
        if (total === 0) return;
        currentIndex = ((targetIndex % total) + total) % total;

        if (track) {
            track.style.transform = `translate3d(-${currentIndex * 100}%, 0, 0)`;
        }

        slides.forEach((slide, idx) => {
            const isActive = idx === currentIndex;
            slide.classList.toggle("is-active", isActive);
            slide.setAttribute("aria-hidden", isActive ? "false" : "true");
            const heading = slide.querySelector(".wpop__title");

            if (heading) {
                if (isActive) {
                    heading.id = "wpop-active-title";
                } else if (heading.id === "wpop-active-title") {
                    heading.removeAttribute("id");
                }
            }
        });

        dots.forEach((dot, idx) => {
            const isActive = idx === currentIndex;
            dot.classList.toggle("is-active", isActive);
            dot.setAttribute("aria-selected", isActive ? "true" : "false");
        });

        if (counterEl) {
            counterEl.textContent = `${currentIndex + 1} / ${total}`;
        }
    }

    prevBtn?.addEventListener("click", () => goToSlide(currentIndex - 1));
    nextBtn?.addEventListener("click", () => goToSlide(currentIndex + 1));

    dots.forEach((dot) => {
        dot.addEventListener("click", () => {
            const idx = Number.parseInt(
                dot.getAttribute("data-wpop-go") || "0",
                10,
            );
            if (!Number.isNaN(idx)) {
                goToSlide(idx);
            }
        });
    });

    // Swipe gesture untuk layar sentuh
    let touchStartX = 0;
    let touchStartY = 0;

    slider?.addEventListener(
        "touchstart",
        (e) => {
            if (e.touches.length !== 1) return;
            touchStartX = e.touches[0].clientX;
            touchStartY = e.touches[0].clientY;
        },
        { passive: true },
    );

    slider?.addEventListener(
        "touchend",
        (e) => {
            if (slides.length <= 1 || e.changedTouches.length !== 1) return;
            const deltaX = e.changedTouches[0].clientX - touchStartX;
            const deltaY = e.changedTouches[0].clientY - touchStartY;

            if (
                Math.abs(deltaX) > 45 &&
                Math.abs(deltaX) > Math.abs(deltaY) * 1.3
            ) {
                goToSlide(deltaX < 0 ? currentIndex + 1 : currentIndex - 1);
            }
        },
        { passive: true },
    );

    function openPopup(resetToFirst = false) {
        if (closeTimer) {
            window.clearTimeout(closeTimer);
            closeTimer = null;
        }

        if (resetToFirst) {
            goToSlide(0);
        }

        lastFocusedEl =
            document.activeElement instanceof HTMLElement
                ? document.activeElement
                : null;
        document.documentElement.style.overflow = "hidden";
        popup.style.setProperty("--mx", "0px");
        popup.style.setProperty("--my", "0px");
        popup.classList.remove("is-closing");
        popup.hidden = false;
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                popup.classList.add("is-open");
                popup
                    .querySelector(".wpop__close")
                    ?.focus({ preventScroll: true });
            });
        });
    }

    function closePopup(rememberSession = true) {
        if (popup.hidden || popup.classList.contains("is-closing")) return;
        if (parallaxRaf) {
            window.cancelAnimationFrame(parallaxRaf);
            parallaxRaf = null;
        }
        if (lightbox && !lightbox.hidden) {
            closeLightbox();
        }
        if (rememberSession) {
            try {
                window.sessionStorage.setItem(SESSION_KEY, "1");
            } catch (_) {}
        }
        popup.classList.remove("is-open");
        popup.classList.add("is-closing");
        closeTimer = window.setTimeout(() => {
            popup.classList.remove("is-closing");
            popup.hidden = true;
            document.documentElement.style.overflow = "";
            if (lastFocusedEl) {
                lastFocusedEl.focus({ preventScroll: true });
            }
        }, 290);
    }

    popup.querySelectorAll("[data-wpop-close]").forEach((btn) => {
        btn.addEventListener("click", () => closePopup(true));
    });

    document.querySelectorAll("[data-wpop-open]").forEach((trigger) => {
        trigger.addEventListener("click", (e) => {
            e.preventDefault();
            openPopup(true);
        });
    });

    function openLightbox(src, title) {
        if (!lightbox || !lightboxImg || !src) return;
        if (lightboxTimer) {
            window.clearTimeout(lightboxTimer);
            lightboxTimer = null;
        }
        lightboxImg.src = src;
        lightboxImg.alt = title || "Pratinjau Brosur";
        if (lightboxCaption) {
            lightboxCaption.textContent = title || "";
        }
        lightbox.classList.remove("is-closing");
        lightbox.hidden = false;
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                lightbox.classList.add("is-open");
                lightbox
                    .querySelector(".wpop-lightbox__close")
                    ?.focus({ preventScroll: true });
            });
        });
    }

    function closeLightbox() {
        if (
            !lightbox ||
            lightbox.hidden ||
            lightbox.classList.contains("is-closing")
        )
            return;
        lightbox.classList.remove("is-open");
        lightbox.classList.add("is-closing");
        lightboxTimer = window.setTimeout(() => {
            lightbox.classList.remove("is-closing");
            lightbox.hidden = true;
            if (lightboxImg) lightboxImg.src = "";
        }, 250);
    }

    popup.querySelectorAll("[data-wpop-zoom]").forEach((zoomBtn) => {
        zoomBtn.addEventListener("click", () => {
            const src = zoomBtn.getAttribute("data-wpop-zoom") || "";
            const title = zoomBtn.getAttribute("data-wpop-zoom-title") || "";
            openLightbox(src, title);
        });
    });

    lightbox?.querySelectorAll("[data-wpop-zoom-close]").forEach((closeBtn) => {
        closeBtn.addEventListener("click", closeLightbox);
    });

    document.addEventListener("keydown", (e) => {
        if (
            lightbox &&
            !lightbox.hidden &&
            !lightbox.classList.contains("is-closing")
        ) {
            if (e.key === "Escape") {
                e.preventDefault();
                closeLightbox();
            }
            return;
        }
        if (popup.hidden || popup.classList.contains("is-closing")) return;
        if (e.key === "Escape") {
            e.preventDefault();
            closePopup(true);
        } else if (e.key === "ArrowRight" && slides.length > 1) {
            e.preventDefault();
            goToSlide(currentIndex + 1);
        } else if (e.key === "ArrowLeft" && slides.length > 1) {
            e.preventDefault();
            goToSlide(currentIndex - 1);
        }
    });

    goToSlide(0);

    let alreadyDismissed = false;

    try {
        alreadyDismissed = window.sessionStorage.getItem(SESSION_KEY) === "1";
    } catch (_) {
        alreadyDismissed = false;
    }

    if (!alreadyDismissed) {
        window.setTimeout(() => {
            openPopup(false);
        }, 450);
    }
});
