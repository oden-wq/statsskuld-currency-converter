const {test}=require('node:test');
const assert=require('node:assert/strict');
const vm=require('node:vm');
const fs=require('node:fs');
const source=fs.readFileSync(require('node:path').join(__dirname,'../assets/converter.js'),'utf8');
function widget(value,from,to,language='en',snapshot={rates:{SEK:1,EUR:0.1,USD:0.125}}){
 const fields={'.statsskuld_currency-amount':{value},'.statsskuld_currency-from':{value:from},'.statsskuld_currency-to':{value:to},output:{textContent:''}};
 return {dataset:{snapshot:JSON.stringify(snapshot),language},querySelector:s=>fields[s],addEventListener(_,fn){this.update=fn},fields};
}
function run(...widgets){vm.runInNewContext(source,{document:{querySelectorAll:()=>widgets},Intl,Number,JSON});}
test('cross currency calculation uses units per SEK',()=>{const w=widget('100','EUR','USD');run(w);assert.equal(w.fields.output.textContent,'US$125.00');});
test('same currency preserves amount',()=>{const w=widget('123.45','EUR','EUR');run(w);assert.equal(w.fields.output.textContent,'€123.45');});
test('invalid values are rejected, zero accepted',()=>{for(const value of ['','-1','1000000000001','abc']){const w=widget(value,'EUR','USD');run(w);assert.equal(w.fields.output.textContent,'Enter a valid amount');}const w=widget('0','EUR','USD');run(w);assert.equal(w.fields.output.textContent,'US$0.00');});
test('instances remain independent on edits',()=>{const a=widget('100','EUR','USD'),b=widget('200','EUR','USD');run(a,b);a.fields['.statsskuld_currency-amount'].value='300';a.update();assert.equal(a.fields.output.textContent,'US$375.00');assert.equal(b.fields.output.textContent,'US$250.00');});
test('unavailable rates leave server-rendered status alone',()=>{const w=widget('100','EUR','USD','en',null);run(w);assert.equal(w.update,undefined);});
