<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop #HTML - FORM</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            margin: 20px;
        }
        h1 {
            font-size: 28px;
            margin-bottom: 20px;
        }
        .form-container {
            width: 500px;
        }
        .form-row {
            display: flex;
            margin-bottom: 10px;
            align-items: flex-start;
        }
        .form-row label {
            width: 170px;
            font-weight: bold;
            font-size: 18px;
        }
        .form-row .input-group {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .form-row input[type="text"],
        .form-row input[type="number"],
        .form-row input[type="date"],
        .form-row select {
            width: 140px;
            height: 26px;
            padding: 2px 5px;
            border: 1px solid #767676;
            border-radius: 2px;
            font-size: 16px;
        }
        .form-row textarea {
            width: 200px;
            height: 70px;
            padding: 5px;
            border: 1px solid #767676;
            border-radius: 2px;
            font-size: 16px;
            resize: both;
        }
        .radio-group {
            display: flex;
            gap: 15px;
            font-size: 16px;
            align-items: center;
        }
        .radio-group label {
            width: auto;
            font-weight: normal;
            margin-right: 5px;
        }
        .checkbox-row {
            margin-top: 20px;
            margin-bottom: 20px;
            font-size: 18px;
            display: flex;
            align-items: center;
        }
        .checkbox-row input {
            margin-right: 10px;
            width: 16px;
            height: 16px;
        }
        .button-row {
            display: flex;
            justify-content: space-between;
            width: 450px;
            margin-top: 20px;
        }
        .button-row button {
            padding: 5px 15px;
            font-size: 16px;
            cursor: pointer;
        }
        .file-input-wrapper {
            font-size: 16px;
        }
    </style>
</head>
<body>

    <h1>Workshop #HTML - FORM</h1>

    <form id="profileForm" action="#" method="POST" enctype="multipart/form-data" onsubmit="return handleSubmit(event)">
        <div class="form-container">

            <!-- ชื่อ -->
            <div class="form-row">
                <label for="firstName">ชื่อ</label>
                <div class="input-group">
                    <input type="text" id="firstName" name="firstName" required>
                </div>
            </div>

            <!-- สกุล -->
            <div class="form-row">
                <label for="lastName">สกุล</label>
                <div class="input-group">
                    <input type="text" id="lastName" name="lastName" required>
                </div>
            </div>

            <!-- วัน/เดือน/ปีเกิด -->
            <div class="form-row">
                <label for="birthDate">วัน/เดือน/ปีเกิด</label>
                <div class="input-group">
                    <input type="date" id="birthDate" name="birthDate" required>
                </div>
            </div>

            <!-- อายุ -->
            <div class="form-row">
                <label for="age">อายุ</label>
                <div class="input-group">
                    <input type="number" id="age" name="age" min="1" max="120" required>
                </div>
            </div>

            <!-- เพศ -->
            <div class="form-row">
                <label>เพศ</label>
                <div class="input-group">
                    <div class="radio-group">
                        <input type="radio" id="male" name="gender" value="ชาย" required>
                        <label for="male">ชาย</label>

                        <input type="radio" id="female" name="gender" value="หญิง">
                        <label for="female">หญิง</label>
                    </div>
                </div>
            </div>

            <!-- รูป -->
            <div class="form-row">
                <label for="photo">รูป</label>
                <div class="input-group">
                    <input type="file" id="photo" name="photo" accept="image/*" class="file-input-wrapper">
                </div>
            </div>

            <!-- ที่อยู่ -->
            <div class="form-row">
                <label for="address">ที่อยู่</label>
                <div class="input-group">
                    <textarea id="address" name="address" required></textarea>
                </div>
            </div>

            <!-- สีที่ชอบ -->
            <div class="form-row">
                <label for="favoriteColor">สีที่ชอบ</label>
                <div class="input-group">
                    <select id="favoriteColor" name="favoriteColor">
                        <option value="สีแดง">สีแดง</option>
                        <option value="สีฟ้า">สีฟ้า</option>
                        <option value="สีเขียว">สีเขียว</option>
                        <option value="สีเหลือง">สีเหลือง</option>
                    </select>
                </div>
            </div>

            <!-- แนวเพลงที่ชอบ -->
            <div class="form-row">
                <label>แนวเพลงที่ชอบ</label>
                <div class="input-group">
                    <div class="radio-group">
                        <input type="radio" id="pop" name="music" value="เพื่อชีวิต" required>
                        <label for="pop">เพื่อชีวิต</label>

                        <input type="radio" id="rock" name="music" value="ลูกทุ่ง">
                        <label for="rock">ลูกทุ่ง</label>

                        <input type="radio" id="other" name="music" value="อื่นๆ">
                        <label for="other">อื่นๆ</label>
                    </div>
                </div>
            </div>

            <!-- ยินยอม -->
            <div class="checkbox-row">
                <input type="checkbox" id="consent" name="consent" value="yes" required>
                <label for="consent">ยินยอมให้เก็บข้อมูล</label>
            </div>

            <!-- ปุ่ม Reset / Submit -->
            <div class="button-row">
                <button type="reset">Reset</button>
                <button type="submit">Submit</button>
            </div>

        </div>
    </form>

    <script>
        function handleSubmit(event) {
            event.preventDefault();
            alert("ส่งข้อมูลสำเร็จ!");
            return false;
        }
    </script>

</body>
</html>
