export function formatNumberInput(input: HTMLInputElement): void {
    input.addEventListener("input", () => {
        const { selectionStart } = input;
        if (selectionStart === null) return;

        // remove all characters except digits and one dot
        let rawValue = input.value.replace(/[^0-9.]/g, "");

        // only allow one decimal point
        const parts = rawValue.split(".");
        if (parts.length > 2) {
            rawValue = parts[0] + "." + parts.slice(1).join("");
        }

        // separate integer and decimal part
        let [integerPart, decimalPart] = rawValue.split(".");
        integerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ','); // add commas
        let formattedValue =
            decimalPart !== undefined ? `${integerPart}.${decimalPart}` : integerPart;

        // calculate cursor adjustment
        const oldLength = input.value.length;
        const newLength = formattedValue.length;
        const diff = newLength - oldLength;

        input.value = formattedValue;

        // restore caret position
        const newPosition = Math.max(selectionStart + diff, 0);
        input.setSelectionRange(newPosition, newPosition);
    });
}
