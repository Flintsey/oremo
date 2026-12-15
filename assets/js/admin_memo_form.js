document.addEventListener("DOMContentLoaded", function() {
    const effectType = document.getElementById("effect-type");
    const dateFields = document.getElementById("effect-date-fields");

    if (!effectType || !dateFields) {
        return;
    }

    const dateInputs = dateFields.querySelectorAll("input[type='datetime-local']");

    function updateDateFields() {
        const isDated = effectType.value === "dated";
        dateFields.hidden = !isDated;
        dateInputs.forEach(input => {
            input.required = isDated;
        });
    }

    effectType.addEventListener("change", updateDateFields);
    updateDateFields();
});
