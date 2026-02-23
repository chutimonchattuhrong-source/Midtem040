<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.1 คำนวณเงินเดือนพนักงาน</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 min-h-screen">

    <nav class="bg-blue-100/80 backdrop-blur-md text-blue-900 p-4 flex justify-between items-center px-10 shadow-sm">
        <div class="flex items-center gap-2">
            <div class="bg-white text-blue-400 p-1 rounded shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                </svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider">สอบกลางภาค</span>
        </div>
        <div class="flex gap-6 text-sm font-medium">
            <a href="#" class="hover:text-pink-500 transition">คำอธิบาย</a>
            <a href="#" class="hover:text-pink-500 transition">การเขียนโปรแกรมแบบมีเงื่อนไข ▾</a>
            <a href="#" class="hover:text-pink-500 transition">เขียนโปรแกรมวนซ้ำ ▾</a>
        </div>
    </nav>

    <div class="flex justify-center items-center mt-20 px-4 pb-20">
        <div class="flex flex-col md:flex-row bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl overflow-hidden max-w-4xl w-full border border-white">
            
            <div class="p-10 flex-1">
                <h2 class="text-2xl font-bold mb-6 text-gray-700">1.1 คำนวณเงินเดือนพนักงาน</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-600 mb-1">ชื่อพนักงาน</label>
                        <input type="text" id="name" placeholder="กรอกชื่อพนักงาน" class="w-full border border-blue-100 bg-blue-50/30 rounded-md p-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-300 outline-none transition">
                    </div>

                    <div>
                        <label class="block text-gray-600 mb-1">จำนวนชั่วโมงทำงาน</label>
                        <input type="number" id="hours" placeholder="เช่น 170" class="w-full border border-blue-100 bg-blue-50/30 rounded-md p-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-300 outline-none transition">
                    </div>

                    <div>
                        <label class="block text-gray-600 mb-1">ตำแหน่งพนักงาน</label>
                        <select id="position" class="w-full border border-blue-100 bg-blue-50/30 rounded-md p-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-300 outline-none transition">
                            <option value="100">ปฏิบัติการ</option>
                            <option value="200">หัวหน้างาน</option>
                            <option value="300">ผู้จัดการ</option>
                        </select>
                    </div>

                    <div class="flex gap-4 mt-8">
                        <button onclick="calculateSalary()" class="bg-pink-300 hover:bg-pink-400 text-white font-bold py-2 px-6 rounded-md transition duration-200 shadow-sm">
                            คำนวณเงินเดือน
                        </button>
                        <button onclick="clearForm()" class="bg-blue-100 hover:bg-blue-200 text-blue-700 font-bold py-2 px-6 rounded-md transition duration-200">
                            เคลียร์ผลลัพธ์
                        </button>
                    </div>

                    <div id="result" class="mt-6 p-4 bg-pink-50/50 rounded-md border-l-4 border-pink-300 hidden text-gray-700">
                    </div>
                </div>
            </div>

            <div class="bg-pink-200/80 p-10 flex-1 text-pink-900 flex flex-col justify-center">
                <h2 class="text-3xl font-bold mb-6 text-center">โปรแกรมคำนวณเงินเดือน</h2>
                <p class="mb-4 text-sm leading-relaxed font-medium">
                    ให้เขียนโปรแกรมที่รับค่าชื่อพนักงาน (name) จำนวนชั่วโมงทำงาน (hours) จากช่อง input และตำแหน่งพนักงาน (position) จาก dropdown โดยมีเงื่อนไขดังนี้
                </p>
                <ul class="space-y-2 text-sm font-medium">
                    <li class="flex items-start">
                        <span class="mr-2 bg-white text-pink-400 rounded-full w-5 h-5 flex items-center justify-center text-xs">•</span> พนักงานระดับปฏิบัติการ: ชั่วโมงละ 100 บาท
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2 bg-white text-pink-400 rounded-full w-5 h-5 flex items-center justify-center text-xs">•</span> พนักงานระดับหัวหน้างาน: ชั่วโมงละ 200 บาท
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2 bg-white text-pink-400 rounded-full w-5 h-5 flex items-center justify-center text-xs">•</span> พนักงานระดับผู้จัดการ: ชั่วโมงละ 300 บาท
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2 bg-white text-pink-400 rounded-full w-5 h-5 flex items-center justify-center text-xs">•</span> ถ้าชั่วโมงทำงานเกิน 160 ชั่วโมงใน 1 เดือน ให้เพิ่มเงินพิเศษ 1.5 เท่า สำหรับชั่วโมงที่เกิน
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        function calculateSalary() {
            const name = document.getElementById('name').value;
            const hours = parseFloat(document.getElementById('hours').value);
            const rate = parseFloat(document.getElementById('position').value);
            const resultDiv = document.getElementById('result');

            if (!name || isNaN(hours)) {
                alert("กรุณากรอกข้อมูลให้ครบถ้วน");
                return;
            }

            let totalSalary = 0;
            let overtimeHours = 0;

            if (hours <= 160) {
                totalSalary = hours * rate;
            } else {
                overtimeHours = hours - 160;
                // 160 ชม. แรกได้เรตปกติ + ชม. ที่เกินได้เรต 1.5 เท่า
                totalSalary = (160 * rate) + (overtimeHours * rate * 1.5);
            }

            resultDiv.classList.remove('hidden');
            // ปรับสีตัวเน้นข้อความใน Javascript ให้ซอฟต์ลง
            resultDiv.innerHTML = `
                <p class="font-bold text-gray-700">คุณ ${name}</p>
                <p class="text-sm">เงินเดือนสุทธิ: <span class="text-xl text-pink-500 font-bold">${totalSalary.toLocaleString()}</span> บาท</p>
                ${overtimeHours > 0 ? `<p class="text-xs text-teal-600 mt-1">(รวมค่าล่วงเวลา ${overtimeHours} ชม. แล้ว)</p>` : ''}
            `;
        }

        function clearForm() {
            document.getElementById('name').value = '';
            document.getElementById('hours').value = '';
            document.getElementById('position').selectedIndex = 0;
            document.getElementById('result').classList.add('hidden');
        }
    </script>
</body>
</html>