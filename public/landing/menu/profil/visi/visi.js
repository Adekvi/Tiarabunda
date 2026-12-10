document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-vm-spotlight]").forEach((card) => {
        card.addEventListener("mousemove", (e) => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty(
                "--mx",
                `${((e.clientX - rect.left) / rect.width) * 100}%`,
            );
            card.style.setProperty(
                "--my",
                `${((e.clientY - rect.top) / rect.height) * 100}%`,
            );
        });
    });

    document.querySelectorAll("[data-copy-visi]").forEach((btn) => {
        btn.addEventListener("click", async () => {
            const text = btn.getAttribute("data-copy-visi");
            const label = btn.querySelector("span");
            try {
                await navigator.clipboard.writeText(text);
                const prev = label.textContent;
                label.textContent = "Tersalin";
                btn.classList.add("is-copied");
                setTimeout(() => {
                    label.textContent = prev;
                    btn.classList.remove("is-copied");
                }, 2000);
            } catch (_) {}
        });
    });
});
