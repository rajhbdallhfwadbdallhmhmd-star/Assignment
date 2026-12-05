
var x = 10;
var x = 20;
x = 30;     
console.log(x);
document.write(x);

let y = 10;
console.log(y);
const z=200;
if (true)
     {
    var a = "var يتسرب لخارج الأقواس";
    let b = "let محمي داخل الأقواس";
    const c = "const محمي داخل الأقواس";
    console.log(b);
}

console.log(a);
let score = 100;
let namee = "أحمد";

document.write(".. يتم كتابة النص المراد طباعته هنا");
document.write("<h1> كتابة نص يقع عليه تأثير وسم من أوسمة ال html</h1>");
document.write("<h1 style='color:red'> css طباعة نص يقع عليه تأثير خصائص ال </h1>");
var name = "ali";
document.write("<br>");
// طباعة قيمة متغير يسبقه جملة نصية
document.write("welcome <br>");

std_namew = window.prompt("أدخل اسمك من فضلك", "اسمك");

//------ رسالة في نافذة منبثقة
alert(" ... أهلا بك في " + std_namew + " في موقعنا");

//----- صندوق كتابة في نافذة منبثقة
let city = window.prompt("أدخل اسم مدينتك من فضلك ؟ ");

//----------- TRUE OR FALSE رسالة مع التأكيد موافق او الغاء قيمة مرجعة --------- //
let con = window.confirm(" هل تريد حفظ البيانات؟");

if( con == true){
    console.log("true");
}else{
    console.log("false");
}
let numinteger = 25; //var numinteger = 25;
let numfloat = 2.4;
let std_name = "Ahmed";
let flag = true;
const dept_num = 20;
std_name = window.prompt("أدخل اسمك من فضلك", "اسمك");
document.write("<b> اسمك هو :" + std_name+ "</b>");






