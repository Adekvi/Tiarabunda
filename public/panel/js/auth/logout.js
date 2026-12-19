(() => {
    const modal = document.querySelector("[data-logout-modal]");
    if (!modal) return;

    let closeTimer = null;
    let isAnimating = false;

    const openLogoutModal = () => {
        window.clearTimeout(closeTimer);
        isAnimating = true;
        modal.removeAttribute("hidden");
        modal.style.removeProperty("display");
        modal.classList.add("is-rendered");
        modal.setAttribute("aria-hidden", "false");

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                modal.classList.add("is-open");
                isAnimating = false;
                modal
                    .querySelector("[data-logout-cancel]")
                    ?.focus({ preventScroll: true });
            });
        });
    };

    const closeLogoutModal = () => {
        if (
            !modal.classList.contains("is-rendered") &&
            !modal.classList.contains("is-open")
        ) {
            return;
        }
        isAnimating = true;
        modal.classList.remove("is-open");
        modal.setAttribute("aria-hidden", "true");

        const finishClose = () => {
            window.clearTimeout(closeTimer);
            modal.classList.remove("is-rendered");
            modal.style.removeProperty("display");
            isAnimating = false;
        };

        modal.addEventListener("transitionend", finishClose, { once: true });
        closeTimer = window.setTimeout(finishClose, 280);
    };

    const observer = new MutationObserver(() => {
        if (isAnimating) return;

        const isHiddenAttr = modal.hasAttribute("hidden");
        const inlineDisplay = modal.style.display;

        if (!isHiddenAttr && inlineDisplay && inlineDisplay !== "none") {
            openLogoutModal();
        } else if (isHiddenAttr || inlineDisplay === "none") {
            if (modal.classList.contains("is-open")) {
                modal.removeAttribute("hidden");
                modal.style.removeProperty("display");
                closeLogoutModal();
            }
        }
    });

    observer.observe(modal, {
        attributes: true,
        attributeFilter: ["hidden", "style"],
    });

    document.addEventListener(
        "click",
        (e) => {
            if (e.target.closest("[data-logout-open], [data-open-logout]")) {
                e.preventDefault();
                openLogoutModal();
                return;
            }

            if (
                e.target.closest("[data-logout-cancel]") ||
                e.target === modal
            ) {
                e.preventDefault();
                closeLogoutModal();
            }
        },
        true,
    );

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && modal.classList.contains("is-open")) {
            closeLogoutModal();
        }
    });

    modal.addEventListener(
        "wheel",
        (e) => {
            if (e.target === modal) e.preventDefault();
        },
        { passive: false },
    );
})();
