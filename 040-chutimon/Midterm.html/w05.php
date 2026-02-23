<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.5 คำนวณค่าบริการอินเทอร์เน็ต</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #fdfcfb; }
        /* Gradient โทนพาสเทล ชมพู-เหลืองนวล */
        .bg-pastel-gradient { background: linear-gradient(135deg, #ffcfdf 0%, #fefdbe 100%); }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-[#e0e7ff] text-[#4338ca] py-4 px-10 flex justify-between items-center shadow-sm">
        <div class="flex items-center gap-2">
            <div class="bg-[#818cf8] p-1.5 rounded-lg shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                </svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-tight">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-8 text-sm font-medium">
            <a href="#" class="hover:text-[#818cf8] transition">คำอธิบาย</a>
            <a href="#" class="text-[#818cf8] border-b-2 border-[#818cf8] pb-1">การเขียนโปรแกรมแบบมีเงื่อนไข ▾</a>
            <a href="#" class="hover:text-[#818cf8] transition">เขียนโปรแกรมวนซ้ำ ▾</a>
        </div>
    </nav>

    <div class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden max-w-5xl w-full flex flex-col md:flex-row border border-[#f1f5f9]">
            
            <div class="flex-1 p-10 lg:p-14">
                <h2 class="text-2xl font-bold text-gray-700 mb-8 border-l-8 border-[#c7d2fe] pl-4">1.5 คำนวณค่าบริการอินเทอร์เน็ต</h2>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-gray-500 mb-2 font-medium">จำนวนชั่วโมงใช้งาน</label>
                        <input type="number" id="hours" placeholder="กรอกจำนวนชั่วโมง" class="w-full border-2 border-[#f1f5f9] rounded-xl p-4 outline-none focus:border-[#c7d2fe] focus:ring-4 focus:ring-[#c7d2fe]/20 transition-all bg-[#f8fafc]">
                    </div>

                    <div>
                        <label class="block text-gray-500 mb-2 font-medium">แพ็กเกจอินเทอร์เน็ต</label>
                        <select id="package" class="w-full border-2 border-[#f1f5f9] rounded-xl p-4 outline-none focus:border-[#c7d2fe] bg-[#f8fafc] cursor-pointer appearance-none">
                            <option value="basic">Basic</option>
                            <option value="premium">Premium</option>
                        </select>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button onclick="calculateInternet()" class="flex-1 bg-[#a5b4fc] hover:bg-[#818cf8] text-white font-bold py-4 rounded-xl shadow-md shadow-[#e0e7ff] transition-all active:scale-95">
                            คำนวณ
                        </button>
                        <button onclick="clearForm()" class="flex-1 bg-[#f1f5f9] hover:bg-[#e2e8f0] text-[#64748b] font-bold py-4 rounded-xl transition-all">
                            ล้างข้อมูล
                        </button>
                    </div>

                    <div id="result" class="mt-6 p-6 bg-[#fff1f2] rounded-2xl border-2 border-dashed border-[#fecdd3] hidden">
                        <p class="text-sm text-[#e11d48] font-medium mb-1">สรุปค่าบริการทั้งหมด:</p>
                        <p id="totalCharge" class="text-4xl font-bold text-gray-700 tracking-tight"></p>
                    </div>
                </div>
            </div>

            <div class="flex-1 bg-pastel-gradient p-10 lg:p-14 text-[#854d0e]">
                <h3 class="text-2xl font-bold mb-6 text-center">รายละเอียดแพ็กเกจ</h3>
                <p class="text-sm mb-8 text-center opacity-80">เลือกแพ็กเกจอินเทอร์เน็ตและกรอกจำนวนชั่วโมงที่ใช้งานเพื่อคำนวณค่าบริการทั้งหมด</p>
                
                <div class="space-y-8 text-sm">
                    <section class="bg-white/40 p-5 rounded-2xl backdrop-blur-sm">
                        <h4 class="font-bold border-b border-[#854d0e]/20 pb-1 mb-3">** แพ็กเกจ Basic **</h4>
                        <ul class="space-y-1 opacity-90 font-medium">
                            <li>• 0-20 ชั่วโมง: 10 บาท/ชั่วโมง</li>
                            <li>• 21-50 ชั่วโมง: 8 บาท/ชั่วโมง</li>
                            <li>• มากกว่า 50 ชั่วโมง: 5 บาท/ชั่วโมง</li>
                            <li class="text-[#b45309] font-bold mt-1">ค่าบริการคงที่: 100 บาท</li>
                        </ul>
                    </section>

                    <section class="bg-white/40 p-5 rounded-2xl backdrop-blur-sm">
                        <h4 class="font-bold border-b border-[#854d0e]/20 pb-1 mb-3">** แพ็กเกจ Premium **</h4>
                        <ul class="space-y-1 opacity-90 font-medium">
                            <li>• 0-20 ชั่วโมง: 15 บาท/ชั่วโมง</li>
                            <li>• 21-50 ชั่วโมง: 12 บาท/ชั่วโมง</li>
                            <li>• มากกว่า 50 ชั่วโมง: 10 บาท/ชั่วโมง</li>
                            <li class="text-[#b45309] font-bold mt-1">ค่าบริการคงที่: 200 บาท</li>
                        </ul>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-[#f8fafc] text-[#94a3b8] py-6 text-center text-xs border-t border-[#f1f5f9]">
        © 2024 ข้อสอบกลางภาค สงวนลิขสิทธิ์ • ชุติมณฑน์ จัตตุรงค์
    </footer>

    <script>
        function calculateInternet() {
            const hours = parseFloat(document.getElementById('hours').value);
            const pkg = document.getElementById('package').value;
            const resultDiv = document.getElementById('result');
            const totalChargeP = document.getElementById('totalCharge');

            if (isNaN(hours) || hours < 0) {
                alert("กรุณากรอกจำนวนชั่วโมงให้ถูกต้อง");
                return;
            }

            let hourlyRate = 0;
            let fixedCharge = 0;

            if (pkg === 'basic') {
                fixedCharge = 100;
                if (hours <= 20) hourlyRate = 10;
                else if (hours <= 50) hourlyRate = 8;
                else hourlyRate = 5;
            } else { // premium
                fixedCharge = 200;
                if (hours <= 20) hourlyRate = 15;
                else if (hours <= 50) hourlyRate = 12;
                else hourlyRate = 10;
            }

            const total = (hours * hourlyRate) + fixedCharge;

            resultDiv.classList.remove('hidden');
            totalChargeP.innerText = total.toLocaleString() + " บาท";
        }

            function clearForm() {
            document.getElementById('hours').value = '';
            document.getElementById('package').selectedIndex = 0;
            document.getElementById('result').classList.add('hidden');
        }
    </script>
</body>
</html>