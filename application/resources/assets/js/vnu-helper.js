class VnuHelper {
  isNumeric(str) {
    if (typeof str === 'number') return true;
    if (typeof str != 'string') return false;
    const reg = /^[\+\-]?\d*\.?\d+(?:[Ee][\+\-]?\d+)?$/;
    return reg.test(str);
  }

  formatMoney(amount, defaultValue = '', decimalCount = 0, decimal = '.', thousands = ',') {
    try {
      decimalCount = Math.abs(decimalCount);
      decimalCount = isNaN(decimalCount) ? 2 : decimalCount;

      if (!this.isNumeric(amount)) {
        return defaultValue;
      }

      const negativeSign = Number(amount) < 0 ? '-' : '';

      amount = Math.abs(Number(amount) || 0).toFixed(decimalCount);

      let i = parseInt(amount).toString();
      let j = i.length > 3 ? i.length % 3 : 0;

      const result =
        negativeSign +
        (j ? i.substr(0, j) + thousands : '') +
        i.substr(j).replace(/(\d{3})(?=\d)/g, '$1' + thousands) +
        (decimalCount
          ? decimal +
          Math.abs(Number(amount) - Number(i))
            .toFixed(decimalCount)
            .slice(2)
          : '');

      return result === '' ? defaultValue : result;
    } catch (e) {
      return defaultValue;
    }
  }

  convertNumberToMoneyOnInput(e) {
    const regex = /\d+/g;

    const input = e.target;
    const rawValue = input.value;
    const selectionStart = input.selectionStart || 0;
    const digitsBeforeCursor = rawValue.slice(0, selectionStart).replace(/\D/g, '').length;

    const value = e.target.value;
    const matches = value.match(regex);
    const moneyStr = matches ? matches.join('') : '';
    const moneyFormated = window.vnuHelper?.formatMoney(moneyStr);

    e.target.value = String(moneyFormated);

    let newCursorPos = 0;
    let digitCount = 0;
    for (let i = 0; i < moneyFormated.length; i++) {
      if (/\d/.test(String(moneyFormated[i]))) {
        digitCount++;
      }
      if (digitCount === digitsBeforeCursor) {
        newCursorPos = i + 1;
        break;
      }
    }

    window.requestAnimationFrame(() => {
      input.setSelectionRange(newCursorPos, newCursorPos);
    });
  }
}

if (typeof window.vnuHelper === 'undefined') {
  window.vnuHelper = new VnuHelper();
}
