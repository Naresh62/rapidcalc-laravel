import {evaluateExpression} from './engine.js?v=157';
// Only a valid prefix followed by binary operators is a pending calculation.
// Domain errors and unmatched parentheses are never silently evaluated.
export function previewExpression(text){
 try{return {state:'complete',value:evaluateExpression(text||'0'),message:''};}
 catch(error){
  if(/[+*/^\-]+$/.test(text)){
   const prefix=text.replace(/[+*/^\-]+$/,'');
   if(prefix)try{return {state:'pending',value:evaluateExpression(prefix),message:'Enter the next number.'};}catch{}
  }
  return {state:'error',value:null,message:error.message};
 }
}
