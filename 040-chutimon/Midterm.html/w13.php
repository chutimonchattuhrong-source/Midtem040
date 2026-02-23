<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.7 ค้นหาจำนวนเฉพาะ - Pastel Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Kanit', sans-serif; 
            background-color: #fdf6f0; /* สีครีมพาสเทล */
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-[#a29bfe] text-white p-4 flex justify-between items-center px-10 shadow-md">
        <div class="flex items-center gap-2">
            <div class="bg-white/30 p-1 rounded">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-6 items-center font-light">
            <a href="#" class="hover:text-[#ffeaa7] transition">คำอธิบาย</a>
            <div class="flex items-center gap-1 cursor-pointer hover:text-[#ffeaa7]">การเขียนโปรแกรมแบบมีเงื่อนไข <span>▼</span></div>
            <div class="flex items-center gap-1 cursor-pointer hover:text-[#ffeaa7]">เขียนโปรแกรมวนซ้ำ <span>▼</span></div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden min-h-[480px] border border-pink-100">
            
            <div class="p-10 flex-1 flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-6 text-[#6c5ce7]">✨ ค้นหาจำนวนเฉพาะ</h2>
                
                <div class="mb-4">
                    <label class="block text-gray-500 mb-1 text-sm font-medium">ช่วงเริ่มต้น (start)</label>
                    <input type="number" id="startInput" placeholder="0" 
                        class="w-full p-3 border border-pink-100 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#fab1a0] bg-[#fff9f9]">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-500 mb-1 text-sm font-medium">ช่วงสิ้นสุด (end)</label>
                    <input type="number" id="endInput" placeholder="100" 
                        class="w-full p-3 border border-pink-100 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#fab1a0] bg-[#fff9f9]">
                </div>

                <div class="flex gap-4">
                    <button onclick="findPrimes()" class="flex-1 bg-[#ffb8b8] hover:bg-[#ffabab] text-white py-3 rounded-2xl font-medium transition duration-300 shadow-sm">
                        ค้นหา
                    </button>
                    <button onclick="clearForm()" class="flex-1 bg-[#dfe6e9] hover:bg-[#b2bec3] text-[#636e72] py-3 rounded-2xl font-medium transition duration-300">
                        ล้างข้อมูล
                    </button>
                </div>
                
                <div id="resultArea" class="mt-6 p-4 bg-[#fff3e0] rounded-2xl hidden border border-[#ffe0b2]">
                    <p class="text-[#e67e22] font-bold mb-2 italic">จำนวนเฉพาะที่พบ:</p>
                    <div id="primeList" class="text-gray-700 break-words font-medium leading-relaxed"></div>
                </div>
            </div>

            <div class="bg-[#ffccbc] p-10 flex-1 text-[#d35400] flex flex-col justify-center">
                <div class="bg-white/40 p-8 rounded-3xl border border-white/50 shadow-inner">
                    <h2 class="text-2xl font-bold mb-6 text-center">รายละเอียดโจทย์</h2>
                    <p class="mb-6 text-center leading-relaxed font-light">
                        กรอกช่วงตัวเลขที่คุณต้องการ <br>เพื่อค้นหา "จำนวนเฉพาะ" ที่ซ่อนอยู่
                    </p>
                    <div class="space-y-4 text-sm">
                        <ul class="space-y-3">
                            <li class="flex items-start gap-2">
                                <span class="bg-white rounded-full px-2 text-xs">1</span>
                                <span>ตัวเลขที่หารลงตัวแค่ 1 และตัวเองเท่านั้น</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="bg-white rounded-full px-2 text-xs">2</span>
                                <span>ระบบจะช่วยคำนวณในช่วงที่คุณเลือก</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-[#efebff] text-[#a29bfe] text-center py-4 text-sm font-medium">
        © 2024 Midterm Exam • Design with <span class="text-pink-400">❤</span> by Jomkwan
    </footer>

    <script>
        function isPrime(num) {
            if (num <= 1) return false;
            for (let i = 2; i <= Math.sqrt(num); i++) {
                if (num % i === 0) return false;
            }
            return true;
        }

        function findPrimes() {
            const startVal = document.getElementById('startInput').value;
            const endVal = document.getElementById('endInput').value;
            
            if (startVal === "" || endVal === "") {
                alert("กรุณากรอกตัวเลขให้ครบก่อนน้าา ~");
                return;
            }

            const start = parseInt(startVal);
            const end = parseInt(endVal);
            const resultArea = document.getElementById('resultArea');
            const primeList = document.getElementById('primeList');

            let primes = [];
            const min = Math.min(start, end);
            const max = Math.max(start, end);

            for (let i = min; i <= max; i++) {
                if (isPrime(i)) {
                    primes.push(i);
                }
            }

            resultArea.classList.remove('hidden');
            if (primes.length > 0) {
                primeList.innerText = primes.join(' • ');
            } else {
                primeList.innerText = "ไม่พบจำนวนเฉพาะในช่วงนี้เลย";
            }
        }

        function clearForm() {
            document.getElementById('startInput').value = "";
            document.getElementById('endInput').value = "";
            document.getElementById('resultArea').classList.add('hidden');
            document.getElementById('primeList').innerText = "";
        }
    </script>
</body>
</html>