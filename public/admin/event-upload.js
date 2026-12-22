const eventImage = document.querySelector('#image');

eventImage.addEventListener('change', () => {
    const file = eventImage.files[0];
    const limit = Number(eventImage.dataset.maxBytes);
    eventImage.setCustomValidity(file?.size > limit ? 'Billedet må højst fylde 5 MB. Vælg et andet billede.' : '');
    eventImage.reportValidity();
});
