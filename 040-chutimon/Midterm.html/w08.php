<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.2 คำนวณผลคูณของตัวเลข</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; }
    </style>
</head>
<body class="bg-[#f3f0ff] min-h-screen flex flex-col">

    <nav class="bg-[#7ea8be] text-white p-4 flex justify-between items-center px-10 shadow-md">
        <div class="flex items-center gap-2">
            <div class="bg-[#a2d2ff] p-1 rounded">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-6 items-center">
            <a href="#" class="hover:text-[#f1f1f1] transition">คำอธิบาย</a>
            <div class="flex items-center gap-1 cursor-pointer">การเขียนโปรแกรมแบบมีเงื่อนไข <span>▼</span></div>
            <div class="flex items-center gap-1 cursor-pointer">เขียนโปรแกรมวนซ้ำ <span>▼</span></div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden min-h-[420px]">
            
            <div class="p-10 flex-1 flex flex-col justify-center bg-white">
                <h2 class="text-2xl font-bold mb-6 text-[#5a5a5a]">2.2 คำนวณผลคูณของตัวเลข</h2>
                <div class="mb-6">
                    <label class="block text-gray-600 mb-2 font-medium">กรอกจำนวนเต็มบวก (n)</label>
                    <input type="number" id="nValue" placeholder="กรอกค่า n" 
                        class="w-full p-3 border border-[#e2e8f0] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#ffccbc] bg-[#fafafa]">
                </div>
                <div class="flex gap-4">
                    <button onclick="calculateProduct()" class="flex-1 bg-[#ffb38a] hover:bg-[#ffa06d] text-white py-3 rounded-xl font-medium transition duration-200 shadow-sm">
                        คำนวณ
                    </button>
                    <button onclick="resetForm()" class="flex-1 bg-[#e2e8f0] hover:bg-[#cbd5e0] text-[#718096] py-3 rounded-xl font-medium transition duration-200">
                        ล้างข้อมูล
                    </button>
                </div>
                
                <div id="resultBox" class="mt-8 p-4 bg-[#fff5f0] rounded-xl hidden border-l-4 border-[#ffb38a]">
                    <p class="text-[#a0522d] text-lg font-bold" id="productResult"></p>
                    <p class="text-gray-500 text-sm mt-1 break-all" id="productProcess"></p>
                </div>
            </div>

            <div class="bg-[#ffb7b2] p-10 flex-1 text-white flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-6 text-center">รายละเอียดโจทย์</h2>
                <p class="mb-6 text-center leading-relaxed text-[#ffffff]">
                    กรอกค่า <strong>n</strong> (จำนวนเต็มบวก) เพื่อคำนวณผลคูณของตัวเลข<br>ตั้งแต่ 1 ถึง <strong>n</strong>
                </p>
                <div class="space-y-4 text-sm bg-white/20 p-6 rounded-2xl backdrop-blur-sm">
                    <p class="font-bold underline">เงื่อนไขการคำนวณ</p>
                    <ul class="space-y-3 list-disc list-inside ml-2 opacity-95">
                        <li>คำนวณผลคูณในช่วง 1 ถึง n</li>
                        <li>ค่าของ n ต้องเป็นจำนวนเต็มบวก</li>
                        <li>แสดงผลลัพธ์เป็นผลคูณทั้งหมด</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-[#b2b2e6] text-white text-center py-4 text-sm">
        © 2024 ข้อสอบกลางภาค สงวนลิขสิทธิ์ • ชุติมณฑน์ จัตตุรงค์
    </footer>
    <script>
        function calculateProduct() {
            const n = parseInt(document.getElementById('nValue').value);
            const resultBox = document.getElementById('resultBox');
            const productResult = document.getElementById('productResult');
            const productProcess = document.getElementById('productProcess');

            if (isNaN(n) || n < 1) {
                alert("กรุณากรอกจำนวนเต็มบวกที่มากกว่า 0");
                return;
            }

            let total = 1;
            let processArr = [];

            for (let i = 1; i <= n; i++) {
                total *= i;
                processArr.push(i);
            }

            resultBox.classList.remove('hidden');
            productResult.innerText = `ผลคูณทั้งหมดคือ : ${total.toLocaleString()}`;
            productProcess.innerText = `(วิธีคิด: ${processArr.join(' × ')})`;
        }

        function resetForm() {
            document.getElementById('nValue').value = "";
            document.getElementById('resultBox').classList.add('hidden');
        }
    </script>
</body>
</html>