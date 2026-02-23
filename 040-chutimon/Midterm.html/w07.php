<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.1 คำนวณผลรวมเลขคู่</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; }
    </style>
</head>
<body class="bg-[#f2f6f9] min-h-screen flex flex-col">

    <nav class="bg-[#8fa6cb] text-white p-4 flex justify-between items-center px-10 shadow-md">
        <div class="flex items-center gap-2">
            <div class="bg-white/30 p-1 rounded">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-6 items-center">
            <a href="#" class="hover:text-blue-100 transition">คำอธิบาย</a>
            <div class="flex items-center gap-1 cursor-pointer hover:text-blue-100">การเขียนโปรแกรมแบบมีเงื่อนไข <span>▼</span></div>
            <div class="flex items-center gap-1 cursor-pointer hover:text-blue-100">เขียนโปรแกรมวนซ้ำ <span>▼</span></div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden min-h-[400px]">
            
            <div class="p-10 flex-1 flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-6 text-[#6b7280]">2.1 คำนวณผลรวมเลขคู่</h2>
                <div class="mb-6">
                    <label class="block text-gray-500 mb-2 font-medium">กรอกจำนวนเต็มบวก (n)</label>
                    <input type="number" id="nValue" placeholder="ระบุตัวเลข เช่น 10" 
                        class="w-full p-3 border-2 border-[#e5e7eb] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#c7c0f3] bg-[#fdfdff] transition">
                </div>
                <div class="flex gap-4">
                    <button onclick="calculateSum()" class="flex-1 bg-[#b2afff] hover:bg-[#9d98f0] text-white py-3 rounded-xl font-medium transition duration-300 shadow-sm">
                        คำนวณ
                    </button>
                    <button onclick="clearResult()" class="flex-1 bg-[#e2e8f0] hover:bg-[#cbd5e1] text-[#64748b] py-3 rounded-xl font-medium transition duration-300">
                        ล้างข้อมูล
                    </button>
                </div>
                
                <div id="resultBox" class="mt-8 p-5 bg-[#f5f3ff] rounded-2xl hidden border-l-8 border-[#b2afff] animate-fade-in">
                    <p class="text-[#6d67e4] text-xl font-bold" id="sumResult"></p>
                    <p class="text-[#8e9aaf] text-sm mt-2 leading-relaxed" id="sumProcess"></p>
                </div>
            </div>

            <div class="bg-[#ffdae0] p-10 flex-1 text-[#a66c75] flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-6 text-center">รายละเอียดโจทย์</h2>
                <p class="mb-6 text-center leading-relaxed">
                    กรอกค่า <span class="bg-white/50 px-2 rounded font-bold">n</span> เพื่อหาผลรวมของ <span class="underline">เลขคู่</span><br>ตั้งแต่ 1 จนถึงตัวเลขที่คุณกำหนด
                </p>
                <div class="bg-white/30 p-6 rounded-2xl space-y-4 text-sm">
                    <p class="font-bold border-b border-[#a66c75]/20 pb-1 italic">Rules of Calculation:</p>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2">
                            <span class="mt-1 text-xs">●</span>
                            <span>เลือกเฉพาะเลขที่หาร 2 ลงตัว</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1 text-xs">●</span>
                            <span>เริ่มนับตั้งแต่ 1 ถึง n</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1 text-xs">●</span>
                            <span>แสดงผลลัพธ์พร้อมรายการตัวเลข</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-[#6b7280] text-gray-200 text-center py-4 text-sm tracking-wide">
        © 2024 ข้อสอบกลางภาค • ผลงานโดย • ชุติมณฑน์ จัตตุรงค์
    </footer>

    <script>
        function calculateSum() {
            const n = parseInt(document.getElementById('nValue').value);
            const resultBox = document.getElementById('resultBox');
            const sumResult = document.getElementById('sumResult');
            const sumProcess = document.getElementById('sumProcess');

            if (isNaN(n) || n < 1) {
                alert("กรุณากรอกจำนวนเต็มบวกที่มากกว่า 0 ครับ");
                return;
            }

            let sum = 0;
            let evens = [];

            for (let i = 1; i <= n; i++) {
                if (i % 2 === 0) {
                    sum += i;
                    evens.push(i);
                }
            }

            resultBox.classList.remove('hidden');
            sumResult.innerText = `ผลรวมเลขคู่คือ : ${sum}`;
            sumProcess.innerText = evens.length > 0 
                ? `รายการตัวเลข: ${evens.join(' + ')}` 
                : "ไม่มีเลขคู่ในช่วงนี้";
        }

        function clearResult() {
            document.getElementById('nValue').value = "";
            document.getElementById('resultBox').classList.add('hidden');
        }
    </script>
</body>
</html>