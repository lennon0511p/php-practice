<?php

// Q1 tic-tac問題
echo "1から100までのカウントを開始します\n\n";

for ($i = 1; $i <= 100; $i++) {
    if ($i % 4 === 0 && $i % 5 === 0) {
        echo "tic-tac\n";
    } elseif ($i % 4 === 0) {
        echo "tic\n";
    } elseif ($i % 5 === 0) {
        echo "tac\n";
    } else {
        echo $i . "\n";
    }
}

// Q2 多次元連想配列
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222',
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444',
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666',
    ],
];

// 問題1
echo $personalInfos[1]['name'] . 'の電話番号は'
    . $personalInfos[1]['tel'] . 'です。' . "\n";

// 問題2
foreach ($personalInfos as $index => $info) {
    $number = $index + 1;
    echo $number . '番目の' . $info['name'] . 'のメールアドレスは'
        . $info['mail'] . 'で、電話番号は' . $info['tel'] . 'です。' . "\n";
}

// 問題3
$ageList = [25, 30, 18];
foreach ($ageList as $index => $age) {
    $personalInfos[$index]['age'] = $age;
}
var_dump($personalInfos);

// Q3 オブジェクト-1
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($subject)
    {
        echo $this->studentName . 'は' . $subject
            . 'の授業に参加しました。学籍番号：' . $this->studentId . "\n";
    }
}

$yamada = new Student(120, '山田');

echo '学籍番号' . $yamada->studentId . '番の生徒は'
    . $yamada->studentName . 'です。' . "\n";

// Q4 オブジェクト-2
$yamada->attend('PHP');

// Q5 定義済みクラス
date_default_timezone_set('Asia/Tokyo');

// 問題1：1ヶ月前の日付
$oneMonthAgo = new DateTime('-1 month');
echo $oneMonthAgo->format('Y-m-d') . "\n";

// 問題2：今日の日付と1992年4月25日との差（総日数）
$today = new DateTime('today');
$pastDate = new DateTime('1992-04-25');
$diff = $today->diff($pastDate);
echo 'あの日から' . $diff->format('%a') . '日経過しました。' . "\n";

?>