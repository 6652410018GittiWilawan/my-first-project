@extends('layouts.main2')

@section('content')
    <div class="container">
        <h1>Gift Page</h1>
        <?php $name = "John Doe"; 
        $age = 20;
        $gpa =3.50;

        echo "ชือ:" . $name . "<br/>";
        ?>
        <br/>
        <?php echo "อายุ: $age ปี "; ?>
        <?php echo "เกรดเฉลี่ย: $gpa "; ?>
        <p>Hello, <?php echo $name; ?>! This is the gift page. Here you can find various gifts and offers.</p>
    </div>
    @endsection