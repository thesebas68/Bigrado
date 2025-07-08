const input = document.getElementById("fotoInput");
const preview = document.getElementById("preview");
const resetButton = document.getElementById("resetButton");

const defaultImage = "../../Img/character.png";

input.addEventListener("change", () => {
    const file = input.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = () => {
        preview.src = reader.result;
        };
        reader.readAsDataURL(file);
    }
});

resetButton.addEventListener("click", () => {
    preview.src = defaultImage;
    input.value = ""; // Borra la selección del input
});
