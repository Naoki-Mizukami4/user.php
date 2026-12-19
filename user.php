<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>ユーザー管理プログラム</h2>
    <?php
    class User
    {
        public $name;
        public $age;

        public function __construct($name, $age)
        {
            $this->name = $name;
            $this->age = $age;
        }

        public function introduce()
        {
            echo "<div class='user-info'>";
            echo "こんにちは、私は{$this->name}です。{this->age}歳です。";
            echo "</div>";
        }

        public function isAdult()
        {
            return $this->age >= 18;
        }
    }

    $user1 = new User("田中太郎", 25);
    $user2 = new User("佐藤花子", 17);
    $user3 = new User("鈴木一郎", 30);

    echo "<h2>成人判定<h2>";

    $users = [$user1, $user2, $user3];
    foreach ($users as $user) {
        if ($user->isAdult()) {
            echo "<p class='adult'>✓ {$user->name}さんは成人です。</p>";
        } else {
            echo "<p class='minor'>✗ {$user->name}さんは未成年です。</p>";
        }

    }


    ?>


</body>

</html>