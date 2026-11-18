const addIngredientRowButton = document.getElementById("add-ingredient-row");

if (addIngredientRowButton) {
	addIngredientRowButton.addEventListener("click", () => {
		const ingredientRows = document.getElementById("ingredient-rows");
		const newRow = ingredientRows.lastElementChild.cloneNode(true);

		newRow.querySelectorAll("input").forEach((input) => (input.value = ""));
		ingredientRows.appendChild(newRow);
		newRow.querySelector("input").focus();
	});
}
