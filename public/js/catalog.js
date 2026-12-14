for (const poster of document.querySelectorAll("[data-poster-image]")) {
    const showPoster = () => {
        poster.classList.toggle("is-loaded", poster.naturalWidth > 0);
    };

    poster.addEventListener("load", showPoster);
    if (poster.complete) {
        showPoster();
    }
}
