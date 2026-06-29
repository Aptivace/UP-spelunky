const modal = document.body.querySelector(".mod-prof-edit");


const openModal = () => {
    modal.classList.toggle("active");
}


const closeModal = (e) => {
    modal.classList.remove("active")
}

