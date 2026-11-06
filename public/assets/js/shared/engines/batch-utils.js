export const fmt=n=>{if(!Number.isFinite(n)||Math.abs(n)>Number.MAX_SAFE_INTEGER)throw Error('Result is outside the supported numeric range.');return String(Number(n.toPrecision(12)));};
export function finite(n,label,min=-1e12,max=1e12){if(!Number.isFinite(n)||n<min||n>max)throw Error(`${label} must be between ${min} and ${max}.`);return n;}
