<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.3 สูตรคูณ - Pastel Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Kanit', sans-serif; 
            background-color: #f7f1ff; /* ม่วงอ่อนพาสเทล */
        }
        /* สไตล์ตารางสูตรคูณพาสเทล */
        .multiplication-row:nth-child(even) { background-color: #fdf2f8; } /* ชมพูอ่อนมาก */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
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
        <div class="bg-white rounded-3xl shadow-xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden min-h-[450px] border border-white">
            
            <div class="p-10 flex-1 flex flex-col justify-center bg-white">
                <h2 class="text-2xl font-bold mb-6 text-[#6c5ce7]">✨ ตารางสูตรคูณ</h2>
                <div class="mb-6">
                    <label class="block text-gray-500 mb-2 font-medium text-sm">เลือกแม่สูตรคูณที่ต้องการ</label>
                    <input type="number" id="multiplierInput" placeholder="เช่น 2, 5, 12" 
                        class="w-full p-3 border border-purple-100 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#81ecec] bg-[#fbfbff] transition-all">
                </div>
                <div class="flex gap-4">
                    <button onclick="generateTable()" class="flex-1 bg-[#55efc4] hover:bg-[#00b894] text-white py-3 rounded-2xl font-medium transition duration-300 shadow-sm">
                        แสดงผล
                    </button>
                    <button onclick="resetTable()" class="flex-1 bg-[#dfe6e9] hover:bg-[#b2bec3] text-[#636e72] py-3 rounded-2xl font-medium transition duration-300">
                        ล้างข้อมูล
                    </button>
                </div>
                
                <div id="resultContainer" class="mt-8 hidden overflow-hidden rounded-2xl border border-mint-100 shadow-inner">
                    <div class="bg-[#81ecec] text-[#00b894] text-center py-2 font-bold" id="resultHeader"></div>
                    <div id="tableBody" class="max-h-60 overflow-y-auto custom-scrollbar bg-white">
                        </div>
                </div>
            </div>

            <div class="bg-[#fab1a0] p-10 flex-1 text-white flex flex-col justify-center relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full"></div>
                
                <div class="relative z-10">
                    <h2 class="text-2xl font-bold mb-6 text-center">รายละเอียดโจทย์</h2>
                    <p class="mb-6 text-center leading-relaxed font-light">
                        เรียนรู้การเขียนโปรแกรมวนซ้ำ (Loop) <br>โดยการสร้างตารางสูตรคูณอัตโนมัติ
                    </p>
                    <div class="bg-white/20 p-6 rounded-2xl backdrop-blur-sm border border-white/30 text-sm">
                        <p class="font-bold mb-3">📍 เงื่อนไขการคำนวณ:</p>
                        <ul class="space-y-3 opacity-95">
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-white rounded-full"></span>
                                แสดงผลการคูณ 1 ถึง 12
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-white rounded-full"></span>
                                คำนวณตามตัวเลขที่ระบุ
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-[#6c5ce7] text-white/80 text-center py-4 text-sm font-light">
        © 2024 Midterm Exam • Design by ชุติมณฑน์ จัตตุรงค์
    </footer>

    <script>
        function generateTable() {
            const input = document.getElementById('multiplierInput');
            const num = parseInt(input.value);
            const container = document.getElementById('resultContainer');
            const tableBody = document.getElementById('tableBody');
            const header = document.getElementById('resultHeader');

            if (isNaN(num)) {
                alert("กรุณากรอกตัวเลขก่อนน้าา ~");
                return;
            }

            header.innerText = `แม่สูตรคูณแม่ ${num}`;
            tableBody.innerHTML = '';
            container.classList.remove('hidden');

            // วนลูปสร้างสูตรคูณ 1-12
            for (let i = 1; i <= 12; i++) {
                const row = document.createElement('div');
                row.className = 'multiplication-row flex justify-between px-10 py-2.5 border-b border-gray-50 text-gray-600 transition-colors hover:bg-cyan-50';
                row.innerHTML = `
                    <span class="font-medium">${num} × ${i}</span>
                    <span class="font-bold text-[#00b894]">${(num * i).toLocaleString()}</span>
                `;
                tableBody.appendChild(row);
            }
        }

        function resetTable() {
            document.getElementById('multiplierInput').value = "";
            document.getElementById('resultContainer').classList.add('hidden');
        }
    </script>
</body>
</html>