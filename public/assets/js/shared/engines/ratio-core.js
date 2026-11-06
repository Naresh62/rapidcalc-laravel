// Browser-side, deterministic ratio engine. No server requests.
const decimalPlaces = (value) => {
  const text = Number(value).toString().toLowerCase();
  if (text.includes('e')) {
    const [mantissa, exp] = text.split('e');
    const fraction = (mantissa.split('.')[1] || '').length;
    return Math.max(0, fraction - Number(exp));
  }
  return (text.split('.')[1] || '').length;
};
const gcd = (a, b) => {
  while (b !== 0) [a, b] = [b, a % b];
  return a;
};
export function simplifyRatio(a, b, multiplier = 2) {
  if (![a, b, multiplier].every(Number.isFinite)) throw new Error('Please enter valid numbers.');
  if (a < 0 || b < 0 || (a === 0 && b === 0)) throw new Error('Enter non-negative values with at least one above zero.');
  if (multiplier <= 0) throw new Error('Multiplier must be positive; zero and negative values do not preserve a ratio.');
  const places = Math.max(decimalPlaces(a), decimalPlaces(b));
  if (places > 8) throw new Error('Use up to 8 decimal places for accurate simplification.');
  const factor = 10 ** places;
  const scaledA = Math.round(a * factor);
  const scaledB = Math.round(b * factor);
  if (!Number.isSafeInteger(scaledA) || !Number.isSafeInteger(scaledB)) throw new Error('Values are too large to simplify accurately.');
  const divisor = gcd(scaledA, scaledB);
  const left = scaledA / divisor;
  const right = scaledB / divisor;
  if (![left * multiplier, right * multiplier].every(Number.isFinite)) throw new Error('Multiplier is too large.');
  return {
    left,
    right,
    original: `${a} : ${b}`,
    equivalent: `${Number((left * multiplier).toPrecision(12))} : ${Number((right * multiplier).toPrecision(12))}`,
    method: places ? `Multiply by ${factor}, then divide by GCD ${divisor}.` : `Divide both values by ${divisor}.`,
  };
}
