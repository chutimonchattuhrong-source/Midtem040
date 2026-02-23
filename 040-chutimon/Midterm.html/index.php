<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คำอธิบายการสอบกลางภาค</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; }
        /* เปลี่ยนสีพื้นหลังเป็นโทนพาสเทล ชมพูอมฟ้า */
        .bg-gradient-custom {
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
        }
        /* Dropdown style */
        .dropdown:hover .dropdown-menu {
            display: block;
        }
    </style>
</head>
<body class="bg-gradient-custom min-h-screen">

    <nav class="bg-white/80 backdrop-blur-md text-gray-700 p-4 sticky top-0 z-50 shadow-sm border-b border-white/50">
        <div class="container mx-auto flex justify-between items-center px-6">
            <div class="flex items-center gap-3">
                <div class="bg-pink-300 text-white p-1.5 rounded-lg shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                    </svg>
                </div>
                <span class="text-xl font-bold tracking-wide text-gray-800">สอบกลางภาค</span>
            </div>
            
            <div class="hidden md:flex gap-8 text-sm font-medium items-center">
                <a href="#" class="text-pink-500 border-b-2 border-pink-400 pb-1">คำอธิบาย</a>
                
                <div class="relative dropdown group">
                    <a href="#" class="hover:text-pink-400 transition flex items-center gap-1 py-2 text-gray-600">
                        การเขียนโปรแกรมแบบมีเงื่อนไข 
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </a>
                    <div class="dropdown-menu absolute hidden bg-white text-gray-600 rounded-lg shadow-xl w-56 mt-0 py-2 border border-pink-100">
                        <a href="w01.php" class="block px-4 py-2 hover:bg-pink-50 hover:text-pink-500 transition border-b border-gray-100">ข้อที่ 1.1 (20 คะแนน)</a>
                        <a href="w02.php" class="block px-4 py-2 hover:bg-pink-50 hover:text-pink-500 transition border-b border-gray-100">ข้อที่ 1.2 (20 คะแนน)</a>
                        <a href="w03.php" class="block px-4 py-2 hover:bg-pink-50 transition border-b border-gray-100 text-gray-400 text-sm">ข้อที่ 1.3 (10 คะแนน)</a>
                        <a href="w04.php" class="block px-4 py-2 hover:bg-pink-50 transition border-b border-gray-100 text-gray-400 text-sm">ข้อที่ 1.4 (10 คะแนน)</a>
                        <a href="w05.php" class="block px-4 py-2 hover:bg-pink-50 transition border-b border-gray-100 text-gray-400 text-sm">ข้อที่ 1.5 (10 คะแนน)</a>
                        <a href="w06.php" class="block px-4 py-2 hover:bg-pink-50 transition text-gray-400 text-sm">ข้อที่ 1.6 (10 คะแนน)</a>
                    </div>
                </div>

                <div class="relative dropdown group">
                    <a href="#" class="hover:text-blue-400 transition flex items-center gap-1 py-2 text-gray-600">
                        เขียนโปรแกรมวนซ้ำ
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </a>
                    <div class="dropdown-menu absolute hidden bg-white text-gray-600 rounded-lg shadow-xl w-56 mt-0 py-2 border border-blue-100">
                         <a href="w07.php" class="block px-4 py-2 hover:bg-blue-50 hover:text-blue-500 transition border-b border-gray-100">ข้อที่ 2.1 (10 คะแนน)</a>
                         <a href="w08.php" class="block px-4 py-2 hover:bg-blue-50 hover:text-blue-500 transition border-b border-gray-100">ข้อที่ 2.2 (10 คะแนน)</a>
                         <a href="w09.php" class="block px-4 py-2 hover:bg-blue-50 hover:text-blue-500 transition border-b border-gray-100">ข้อที่ 2.3 (10 คะแนน)</a>
                         <a href="w10.php" class="block px-4 py-2 hover:bg-blue-50 hover:text-blue-500 transition border-b border-gray-100">ข้อที่ 2.4 (10 คะแนน)</a>
                         <a href="w11.php" class="block px-4 py-2 hover:bg-blue-50 hover:text-blue-500 transition border-b border-gray-100">ข้อที่ 2.5 (10 คะแนน)</a>
                         <a href="w12.php" class="block px-4 py-2 hover:bg-blue-50 hover:text-blue-500 transition border-b border-gray-100">ข้อที่ 2.6 (20 คะแนน)</a>
                         <a href="w13.php" class="block px-4 py-2 hover:bg-blue-50 hover:text-blue-500 transition">ข้อที่ 2.7 (30 คะแนน)</a>  
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto py-12 px-4">
        <div class="bg-white/90 backdrop-blur-md rounded-3xl shadow-xl overflow-hidden max-w-5xl mx-auto border border-white">
            
            <div class="p-8 text-center border-b border-gray-100">
                <h1 class="text-3xl font-bold text-gray-700 mb-8">คำอธิบายการสอบกลางภาค</h1>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left bg-white/60 p-6 rounded-2xl border border-pink-100">
                    <div class="space-y-2 text-gray-600">
                        <p><span class="font-medium text-pink-500">สอบกลางภาค:</span> ภาคเรียนที่ 2/2567</p>
                        <p><span class="font-medium text-pink-500">รหัสวิชา:</span> 31910-2011</p>
                        <p><span class="font-medium text-pink-500">แผนกสาขาวิชา:</span> เทคโนโลยีธุรกิจดิจิทัล</p>
                    </div>
                    <div class="space-y-2 text-gray-600">
                        <p><span class="font-medium text-pink-500">วิชา:</span> การพัฒนาเว็บไซต์ทางธุรกิจ</p>
                        <p><span class="font-medium text-pink-500">นักเรียน:</span> ชุติมณฑน์ จัตตุรงค์</p>
                        <p><span class="font-medium text-pink-500">วิทยาลัย:</span> วิทยาลัยเทคนิคสระบุรี</p>
                    </div>
                </div>
            </div>

            <div class="p-6 bg-pink-50/50 text-center border-b border-gray-100">
                <p class="text-gray-600">
                    กรุณาเลือกทำข้อสอบตามหัวข้อด้านล่างตามลำดับ หรือเลือกทำเฉพาะข้อที่สนใจ
                </p>
                <p class="text-sm mt-1">
                    โดยต้องเลือกทำ <span class="text-pink-500 font-medium">"การเขียนโปรแกรมแบบมีเงื่อนไข" ให้ได้ 20 คะแนน</span> 
                    และ <span class="text-blue-500 font-medium">"การเขียนโปรแกรมแบบวนซ้ำ" 20 คะแนน</span>
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-gray-100">
                
                <div class="p-8 hover:bg-pink-50/30 transition">
                    <h3 class="text-lg font-bold text-gray-700 mb-6 flex items-center gap-2">
                        <span class="bg-pink-100 text-pink-500 w-8 h-8 flex items-center justify-center rounded-full">1</span>
                        ข้อที่ 1.1 - 1.6 การเขียนโปรแกรมแบบมีเงื่อนไข (20 คะแนน)
                    </h3>
                    <ul class="space-y-3">
                        <li class="flex justify-between items-center group">
                            <a href="w01.php" class="text-gray-500 group-hover:text-pink-400 transition">1. คำนวณเงินเดือนพนักงาน</a>
                            <span class="text-xs bg-pink-100 text-pink-500 px-2 py-1 rounded-full font-medium">(20 คะแนน)</span>
                        </li>
                        <li class="flex justify-between items-center group">
                            <a href="w02.php" class="text-gray-500 group-hover:text-pink-400 transition">2. คำนวณภาษีรถยนต์</a>
                            <span class="text-xs bg-pink-100 text-pink-500 px-2 py-1 rounded-full font-medium">(20 คะแนน)</span>
                        </li>
                        <li class="flex justify-between items-center group">
                            <a href="w03.php" class="text-gray-500 group-hover:text-pink-400 transition">3. คำนวณค่าไฟฟ้า</a>
                            <span class="text-xs bg-orange-100 text-orange-400 px-2 py-1 rounded-full">(10 คะแนน)</span>
                        </li>
                        <li class="flex justify-between items-center group">
                            <a href="w04.php" class="text-gray-500 group-hover:text-pink-400 transition">4. คำนวณค่าแรงพนักงาน</a>
                            <span class="text-xs bg-orange-100 text-orange-400 px-2 py-1 rounded-full">(10 คะแนน)</span>
                        </li>
                        <li class="flex justify-between items-center group">
                            <a href="w05.php" class="text-gray-500 group-hover:text-pink-400 transition">5. คำนวณค่าบริการอินเทอร์เน็ต</a>
                            <span class="text-xs bg-orange-100 text-orange-400 px-2 py-1 rounded-full">(10 คะแนน)</span>
                        </li>
                        <li class="flex justify-between items-center group">
                            <a href="w06.php" class="text-gray-500 group-hover:text-pink-400 transition">6. เช็คเลขคู่หรือเลขคี่</a>
                            <span class="text-xs bg-orange-100 text-orange-400 px-2 py-1 rounded-full">(10 คะแนน)</span>
                        </li>
                    </ul>
                </div>

                <div class="p-8 hover:bg-blue-50/30 transition">
                    <h3 class="text-lg font-bold text-gray-700 mb-6 flex items-center gap-2">
                        <span class="bg-blue-100 text-blue-500 w-8 h-8 flex items-center justify-center rounded-full">2</span>
                        ข้อที่ 2.1 - 2.7 การเขียนโปรแกรมแบบวนซ้ำ (20 คะแนน)
                    </h3>
                    <ul class="space-y-3">
                        <li class="flex justify-between items-center group">
                            <a href="w07.php" class="text-gray-500 group-hover:text-blue-400 transition">1. คำนวณผลรวมเลขคู่</a>
                            <span class="text-xs bg-orange-100 text-orange-400 px-2 py-1 rounded-full">(10 คะแนน)</span>
                        </li>
                        <li class="flex justify-between items-center group">
                            <a href="w08.php" class="text-gray-500 group-hover:text-blue-400 transition">2. คำนวณผลคูณของตัวเลข</a>
                            <span class="text-xs bg-orange-100 text-orange-400 px-2 py-1 rounded-full">(10 คะแนน)</span>
                        </li>
                        <li class="flex justify-between items-center group">
                            <a href="w09.php" class="text-gray-500 group-hover:text-blue-400 transition">3. สูตรคูณ</a>
                            <span class="text-xs bg-orange-100 text-orange-400 px-2 py-1 rounded-full">(10 คะแนน)</span>
                        </li>
                        <li class="flex justify-between items-center group">
                            <a href="w10.php" class="text-gray-500 group-hover:text-blue-400 transition">4. สร้างรูปแบบตัวเลขสามเหลี่ยม</a>
                            <span class="text-xs bg-orange-100 text-orange-400 px-2 py-1 rounded-full">(10 คะแนน)</span>
                        </li>
                        <li class="flex justify-between items-center group">
                            <a href="w11.php" class="text-gray-500 group-hover:text-blue-400 transition">5. สร้างรูปดาวแบบพีระมิด</a>
                            <span class="text-xs bg-orange-100 text-orange-400 px-2 py-1 rounded-full">(10 คะแนน)</span>
                        </li>
                        <li class="flex justify-between items-center group">
                            <a href="w12.php" class="text-gray-500 group-hover:text-blue-400 transition font-medium">6. คำนวณเลขยกกำลัง</a>
                            <span class="text-xs bg-pink-100 text-pink-500 px-2 py-1 rounded-full font-medium">(20 คะแนน)</span>
                        </li>
                        <li class="flex justify-between items-center group">
                            <a href="w13.php" class="text-gray-500 group-hover:text-blue-400 transition font-medium">7. ค้นหาจำนวนเฉพาะ</a>
                            <span class="text-xs bg-blue-300 text-white px-2 py-1 rounded-full font-medium">(30 คะแนน)</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>

        <footer class="mt-8 text-center text-gray-600 font-medium text-sm drop-shadow-sm">
            © 2024 ข้อสอบกลางภาค สงวนลิขสิทธิ์ ชุติมณฑน์ จัตตุรงค์
        </footer>
    </div>

</body>
</html>