(() => {
    const judhulInput = document.getElementById("mnfJudhul");
    const tandhaInput = document.getElementById("mnfTandha");
    const isPemisahCheckbox = document.getElementById("mnfIsPemisah");
    const tampilNgarepCheckbox = document.getElementById("mnfTampilNgarep");

    if (!judhulInput || !tandhaInput) return;

    const slugify = (text) =>
        String(text)
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .replace(/[^a-z0-9]+/g, "-")
            .replace(/^-+|-+$/g, "");

    const syncSlug = () => {
        const base = slugify(judhulInput.value);
        if (!base) {
            tandhaInput.value = "";
            return;
        }
        tandhaInput.value =
            isPemisahCheckbox && isPemisahCheckbox.checked
                ? `sep-${base}`
                : base;
    };

    judhulInput.addEventListener("input", syncSlug);
    judhulInput.addEventListener("change", syncSlug);

    if (judhulInput.value.trim() !== "" && tandhaInput.value.trim() === "") {
        syncSlug();
    }

    if (isPemisahCheckbox) {
        isPemisahCheckbox.addEventListener("change", () => {
            if (isPemisahCheckbox.checked && tampilNgarepCheckbox) {
                tampilNgarepCheckbox.checked = false;
            }
            syncSlug();
        });
    }
})();
