<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.6 เช็คเลขคู่หรือเลขคี่</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; }
    </style>
</head>
<body class="bg-[#f0f7ff] min-h-screen flex flex-col">

    <nav class="bg-[#7d9bbd] text-white p-4 flex justify-between items-center px-10 shadow-md">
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
        <div class="bg-white rounded-2xl shadow-xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden">
            
            <div class="p-10 flex-1">
                <h2 class="text-2xl font-bold mb-6 text-[#5a6a85]">1.6 เช็คเลขคู่หรือเลขคี่</h2>
                <div class="mb-6">
                    <label class="block text-gray-500 mb-2">กรอกตัวเลข</label>
                    <input type="number" id="numberInput" placeholder="กรอกตัวเลขที่นี่..." 
                        class="w-full p-3 border-2 border-[#e2e8f0] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#a5d8ff] bg-[#fcfdff] transition">
                </div>
                <div class="flex gap-4">
                    <button onclick="checkNumber()" class="flex-1 bg-[#a7d7c5] hover:bg-[#94c7b3] text-[#2d4a3e] py-3 rounded-xl font-medium transition duration-300 shadow-sm">
                        ตรวจสอบ
                    </button>
                    <button onclick="clearForm()" class="flex-1 bg-[#e2e8f0] hover:bg-[#cbd5e1] text-[#64748b] py-3 rounded-xl font-medium transition duration-300 shadow-sm">
                        เคลียร์ผลลัพธ์
                    </button>
                </div>
                <div id="resultArea" class="mt-8 text-center text-xl font-bold min-h-[1.75rem]"></div>
            </div>

            <div class="bg-[#ffcfd2] p-10 flex-1 text-[#8b4347] flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-4 text-center">วิธีการตรวจสอบ</h2>
                <p class="mb-4 text-center opacity-90">โปรแกรมจะตรวจสอบตัวเลขที่กรอกว่าเป็นเลขคู่หรือเลขคี่ โดยมีหลักการง่ายๆ ดังนี้:</p>
                <div class="bg-white/40 p-6 rounded-2xl">
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-[#8b4347] rounded-full"></span>
                            <span><b>เลขคู่:</b> หารด้วย 2 ลงตัว (เศษเป็น 0)</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-[#8b4347] rounded-full"></span>
                            <span><b>เลขคี่:</b> หารด้วย 2 ไม่ลงตัว (เหลือเศษ)</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-[#5a6a85] text-blue-50 text-center py-4 text-sm tracking-wide">
        © 2024 ข้อสอบกลางภาค • สงวนลิขสิทธิ์ • ชุติมณฑน์ จัตตุรงค์
    </footer>

    <script>
        function checkNumber() {
            const input = document.getElementById('numberInput').value;
            const resultArea = document.getElementById('resultArea');
            
            if (input === "") {
                alert("กรุณากรอกตัวเลขก่อนครับ");
                return;
            }

            const num = parseInt(input);
            if (num % 2 === 0) {
                resultArea.innerText = `เลข ${num} คือ : เลขคู่`;
                // ใช้สีเขียวและแดงโทนพาสเทลเข้มเพื่อให้มองเห็นชัดบนพื้นขาว
                resultArea.className = "mt-8 text-center text-2xl font-bold text-[#68a691] animate-bounce";
            } else {
                resultArea.innerText = `เลข ${num} คือ : เลขคี่`;
                resultArea.className = "mt-8 text-center text-2xl font-bold text-[#e57373] animate-bounce";
            }
        }

        function clearForm() {
            document.getElementById('numberInput').value = "";
            document.getElementById('resultArea').innerText = "";
            document.getElementById('resultArea').className = "mt-8 text-center text-xl font-bold";
        }
    </script>
</body>
</html>