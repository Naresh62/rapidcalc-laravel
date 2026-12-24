// Display the last entered operand without evaluating the expression.
export function entryDisplay(text){
 const matches=[...String(text).matchAll(/(?:\d+(?:\.\d*)?|\.\d+)(?:[eE][+-]?\d+)?|pi/g)];
 if(!matches.length)return '0';
 const last=matches.at(-1);let value=last[0],before=text.slice(0,last.index).trimEnd();
 if(before.endsWith('-')){const prefix=before.slice(0,-1).trimEnd();if(!prefix||/[+*/^(\-]$/.test(prefix))value='-'+value;}
 if(value==='pi')value='π';
 if(text.slice(last.index+last[0].length).startsWith('%'))value+='%';
 return value;
}
