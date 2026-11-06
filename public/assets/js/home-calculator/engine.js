// Pure expression parser. Never uses eval(), Function(), or a calculation API.
export function evaluateExpression(expression){
 if(typeof expression!=='string'||expression.length>256)throw Error('Use an expression of up to 256 characters.');
 const source=expression.replaceAll('×','*').replaceAll('÷','/').replaceAll('−','-').replaceAll('π','pi');let at=0;const tokens=[];
 while(at<source.length){const text=source.slice(at);const spaces=text.match(/^\s+/);if(spaces){at+=spaces[0].length;continue;}
  const number=text.match(/^(?:\d+(?:\.\d*)?|\.\d+)(?:[eE][+-]?\d+)?/);
  if(number){const value=Number(number[0]);if(!Number.isFinite(value))throw Error('Number is too large.');tokens.push({type:'number',value});at+=number[0].length;}
  else{const name=text.match(/^[a-z]+/i);if(name){tokens.push({type:'name',value:name[0].toLowerCase()});at+=name[0].length;}else if('+-*/^()%'.includes(text[0])){tokens.push({type:text[0]});at++;}else throw Error('Unsupported character. Use calculator keys or arithmetic operators.');}
  if(tokens.length>128)throw Error('Expression is too long.');
 }
 if(!tokens.length)throw Error('Enter a calculation.');let pos=0,depth=0;
 const peek=()=>tokens[pos]?.type;
 const take=type=>{if(peek()!==type)throw Error('Check the expression and parentheses.');return tokens[pos++];};
 const checked=n=>{if(!Number.isFinite(n))throw Error('Result is undefined or outside the numeric range.');return Object.is(n,-0)?0:n;};
 function primary(){let value;
  if(peek()==='number')value=take('number').value;
  else if(peek()==='('){if(++depth>40)throw Error('Too many nested parentheses.');take('(');value=expressionRule();take(')');depth--;}
  else if(peek()==='name'){const name=take('name').value;if(name==='pi')value=Math.PI;else{
   if(!['sqrt','square','sin','cos','log','ln','inv','neg'].includes(name))throw Error('Unsupported function.');
   if(++depth>40)throw Error('Too many nested functions.');take('(');const argument=expressionRule();take(')');depth--;
   if(name==='sqrt'){if(argument<0)throw Error('Square root requires a non-negative value.');value=Math.sqrt(argument);}
   if(name==='square')value=argument*argument;
   if(name==='sin')value=Math.sin(argument*Math.PI/180);
   if(name==='cos')value=Math.cos(argument*Math.PI/180);
   if(name==='log'||name==='ln'){if(argument<=0)throw Error('Logarithms require a positive value.');value=name==='log'?Math.log10(argument):Math.log(argument);}
   if(name==='inv'){if(argument===0)throw Error('Cannot divide by zero.');value=1/argument;}
   if(name==='neg')value=-argument;
  }}else throw Error('Enter a number or complete the expression.');
  while(peek()==='%'){take('%');value/=100;}return checked(value);
 }
 function power(){let value=primary();if(peek()==='^'){take('^');value=checked(value**unary());}return value;}
 function unary(){if(peek()==='+'){take('+');return unary();}if(peek()==='-'){take('-');return checked(-unary());}return power();}
 function term(){let value=unary();while(peek()==='*'||peek()==='/'){const operator=tokens[pos++].type;const right=unary();if(operator==='/'&&right===0)throw Error('Cannot divide by zero.');value=checked(operator==='*'?value*right:value/right);}return value;}
 function expressionRule(){let value=term();while(peek()==='+'||peek()==='-'){const operator=tokens[pos++].type;const right=term();value=checked(operator==='+'?value+right:value-right);}return value;}
 const result=expressionRule();if(pos!==tokens.length)throw Error('Add an operator between values and check parentheses.');return result;
}
export function displayNumber(value){if(!Number.isFinite(value))throw Error('Invalid result.');return String(Number(value.toPrecision(12)));}
