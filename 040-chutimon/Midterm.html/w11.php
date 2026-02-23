<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.5 สร้างรูปดาวแบบพีระมิด - Pastel Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; }
        .star-output {
            line-height: 1.2;
            letter-spacing: 0.1em;
            font-family: 'Courier New', Courier, monospace;
        }
    </style>
</head>
<body class="bg-[#fdfcf0] min-h-screen flex flex-col">

    <nav class="bg-[#a29bfe] text-white p-4 flex justify-between items-center px-10 shadow-md">
        <div class="flex items-center gap-2">
            <div class="bg-white/30 p-1 rounded">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-6 items-center">
            <a href="#" class="hover:text-yellow-200 transition">คำอธิบาย</a>
            <div class="flex items-center gap-1 cursor-pointer hover:text-yellow-200 transition">การเขียนโปรแกรมแบบมีเงื่อนไข <span>▼</span></div>
            <div class="flex items-center gap-1 cursor-pointer hover:text-yellow-200 transition">เขียนโปรแกรมวนซ้ำ <span>▼</span></div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden min-h-[420px] border border-purple-100">
            
            <div class="p-10 flex-1 flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-6 text-[#6c5ce7]">2.5 สร้างรูปดาวแบบพีระมิด</h2>
                <div class="mb-6">
                    <label class="block text-gray-500 mb-2 font-medium">กรอกจำนวนแถว (n)</label>
                    <input type="number" id="rowInput" placeholder="กรอกค่า n" 
                        class="w-full p-3 border border-purple-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#fdcb6e] bg-[#f9f9ff]">
                </div>
                <div class="flex gap-4">
                    <button onclick="generatePyramid()" class="flex-1 bg-[#55efc4] hover:bg-[#00b894] text-[#2d3436] py-3 rounded-xl font-bold transition duration-300 shadow-sm">
                        แสดงรูปแบบ
                    </button>
                    <button onclick="clearAll()" class="flex-1 bg-[#dfe6e9] hover:bg-[#b2bec3] text-[#636e72] py-3 rounded-xl font-medium transition duration-300">
                        ล้างข้อมูล
                    </button>
                </div>
                
                <div id="resultArea" class="mt-8 p-6 bg-[#f1f2f6] rounded-2xl hidden border border-dashed border-[#a29bfe] overflow-x-auto">
                    <pre id="starOutput" class="star-output text-center text-lg text-[#6c5ce7] font-bold"></pre>
                </div>
            </div>

            <div class="bg-[#fab1a0] p-10 flex-1 text-white flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-6 text-center">รายละเอียดโจทย์</h2>
                <p class="mb-6 text-center leading-relaxed text-white/90">
                    ใส่ตัวเลขจำนวนแถวเพื่อสร้างพีระมิดดาวที่สวยงาม ระบบจะคำนวณการเว้นวรรคให้อัตโนมัติ
                </p>
                <div class="space-y-4 text-sm bg-white/20 p-6 rounded-2xl border border-white/30">
                    <p class="font-bold underline">**เงื่อนไขการคำนวณ**</p>
                    <ul class="space-y-3 list-disc list-inside ml-2 opacity-95">
                        <li>ใช้ Loop ซ้อนเพื่อจัดการช่องว่างและดาว</li>
                        <li>สูตรจำนวนดาวในแต่ละแถวคือ $2n - 1$</li>
                        <li>แสดงผลตรงกลาง (Center Alignment)</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-[#dfe6e9] text-[#b2bec3] text-center py-4 text-xs font-light">
        © 2024 ข้อสอบกลางภาค • สไตล์พาสเทล • ชุติมณฑน์ จัตตุรงค์
    </footer>

    <script>
        function generatePyramid() {
            const n = parseInt(document.getElementById('rowInput').value);
            const resultArea = document.getElementById('resultArea');
            const starOutput = document.getElementById('starOutput');

            if (isNaN(n) || n < 1) {
                alert("กรุณากรอกจำนวนแถวที่มากกว่า 0 ครับ");
                return;
            }

            let result = "";
            for (let i = 1; i <= n; i++) {
                let spaces = " ".repeat(n - i);
                let stars = "*".repeat(2 * i - 1);
                result += spaces + stars + "\n";
            }

            resultArea.classList.remove('hidden');
            starOutput.textContent = result;
        }

        function clearAll() {
            document.getElementById('rowInput').value = "";
            document.getElementById('resultArea').classList.add('hidden');
            document.getElementById('starOutput').textContent = "";
        }
    </script>
</body>
</html>