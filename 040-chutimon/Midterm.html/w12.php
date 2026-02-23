<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.6 คำนวณเลขยกกำลัง - Pastel Version</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; }
    </style>
</head>
<body class="bg-[#f7fbff] min-h-screen flex flex-col">

    <nav class="bg-[#81ecec] text-[#2d3436] p-4 flex justify-between items-center px-10 shadow-sm">
        <div class="flex items-center gap-2">
            <div class="bg-white/50 p-1 rounded-lg">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="#636e72"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-6 items-center font-medium">
            <a href="#" class="hover:text-white transition">คำอธิบาย</a>
            <div class="flex items-center gap-1 cursor-pointer hover:text-white transition">การเขียนโปรแกรมแบบมีเงื่อนไข <span>▼</span></div>
            <div class="flex items-center gap-1 cursor-pointer hover:text-white transition">เขียนโปรแกรมวนซ้ำ <span>▼</span></div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-4">
        <div class="bg-white rounded-[2rem] shadow-xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden min-h-[450px] border border-blue-50">
            
            <div class="p-10 flex-1 flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-6 text-[#74b9ff]">2.6 คำนวณเลขยกกำลัง</h2>
                
                <div class="mb-4">
                    <label class="block text-gray-400 mb-1 text-sm font-medium">ฐาน (Base)</label>
                    <input type="number" id="baseInput" placeholder="กรอกฐาน" 
                        class="w-full p-3 border border-blue-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#fab1a0] bg-[#f9fbff]">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-400 mb-1 text-sm font-medium">เลขชี้กำลัง (Exponent)</label>
                    <input type="number" id="expInput" placeholder="กรอกเลขชี้กำลัง" 
                        class="w-full p-3 border border-blue-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#fab1a0] bg-[#f9fbff]">
                </div>

                <div class="flex gap-4">
                    <button onclick="calculatePower()" class="flex-1 bg-[#ffb7b2] hover:bg-[#ff9aa2] text-white py-3 rounded-xl font-bold transition duration-300 shadow-sm">
                        คำนวณ
                    </button>
                    <button onclick="clearForm()" class="flex-1 bg-[#f1f2f6] hover:bg-[#dfe6e9] text-[#b2bec3] py-3 rounded-xl font-medium transition duration-300">
                        เคลียร์ผลลัพธ์
                    </button>
                </div>
                
                <div id="resultArea" class="mt-8 p-4 bg-[#fff0f0] rounded-2xl text-center text-xl font-bold text-[#ff7675] hidden border border-[#ffe0e0]"></div>
            </div>

            <div class="bg-[#ffdac1] p-10 flex-1 text-[#636e72] flex flex-col justify-center">
                <div class="bg-white/40 p-8 rounded-[1.5rem] backdrop-blur-sm">
                    <h2 class="text-2xl font-bold mb-6 text-center text-[#e17055]">วิธีการคำนวณ</h2>
                    <p class="mb-6 text-center leading-relaxed font-light">
                        โปรแกรมใช้การ <span class="font-bold">Loop</span> เพื่อคูณตัวเลขซ้ำตามจำนวนครั้งของเลขชี้กำลัง
                    </p>
                    <div class="space-y-4 text-sm">
                        <ul class="space-y-3">
                            <li class="flex items-start gap-2">
                                <span class="text-[#ff7675]">✔</span> 
                                <span>หากเป็นบวก: คูณฐานซ้ำ $n$ ครั้ง</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-[#ff7675]">✔</span> 
                                <span>หากเป็นลบ: คำนวณเป็นเศษส่วน ($1/x$)</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-[#dfe6e9] text-[#b2bec3] text-center py-4 text-xs font-light">
        © 2024 ข้อสอบกลางภาค • Pastel Design • ชุติมณฑน์ จัตตุรงค์
    </footer>

    <script>
        function calculatePower() {
            const base = parseFloat(document.getElementById('baseInput').value);
            const exp = parseInt(document.getElementById('expInput').value);
            const resultArea = document.getElementById('resultArea');

            if (isNaN(base) || isNaN(exp)) {
                alert("กรุณากรอกข้อมูลให้ครบถ้วนครับ");
                return;
            }

            let result = 1;
            const absoluteExp = Math.abs(exp);

            // ใช้การวนลูป (Loop) ตามที่โจทย์กำหนด
            for (let i = 0; i < absoluteExp; i++) {
                result *= base;
            }

            // จัดการกรณีเลขชี้กำลังติดลบ
            if (exp < 0) {
                result = 1 / result;
            }

            resultArea.classList.remove('hidden');
            resultArea.innerText = `ผลลัพธ์คือ : ${result.toLocaleString()}`;
        }

        function clearForm() {
            document.getElementById('baseInput').value = "";
            document.getElementById('expInput').value = "";
            document.getElementById('resultArea').innerText = "";
            document.getElementById('resultArea').classList.add('hidden');
        }
    </script>
</body>
</html>