const Change = document.querySelectorAll('.gallary-img-photo-page');


Change.forEach(image => {
    image.addEventListener('click', () => {
        image.classList.toggle('resize');
      
    });
});






