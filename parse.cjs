const fs = require('fs');
const html = fs.readFileSync('temp_home.html', 'utf8');
const scriptRegex = /<script>([\s\S]*?)<\/script>/gi;
let match;
while ((match = scriptRegex.exec(html)) !== null) {
    const code = match[1];
    try {
        new Function(code);
    } catch (e) {
        console.error("Syntax Error found!");
        console.error(e);
        console.error("Code snippet:");
        console.error(code.substring(0, 500));
        process.exit(1);
    }
}
console.log("No syntax errors found.");
