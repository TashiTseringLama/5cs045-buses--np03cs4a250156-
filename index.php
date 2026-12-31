<?php
<h1>My first PHP page</h1>
<html>
<body>

<form action="add.php" method="post">
Name: <input type="text" name="name"><br>
E-mail: <input type="text" name="email"><br>
<input type="submit">
</form>

</body>
</html>
?>






























!.create a table 
in phpmyadmin
2 connect to your dat\bases
con mac,create a folder config.php, write your username and server password in it your database name in the same as your username,create connect.php,connect your database with pdo,
set the error mode to exception




3 write the form 


.create index.php. at the top ,require connect.php
wrte Buses in an h1
make a form withh 1 button and these 3 inputs.
bus_name text input 
seats number input
city_id  number input 
when the form is submitted ,insert the new bus into exam_buses.
use a prepared statement.
then go back to index.php with header().
4.show your buses with a joint 
under the form , show all your buses in the html table, show 3 coloumn: bus_name,seats and city_name .
the city's name is in the table exam_cities.
use a joint a city_id to get it.
print every value with htmlspewacialchars().
craete a style.css and link it.Give the table a margin and cell padding now upload to server ..



5 add 5 buses with your form . server ma 
add 5 diiferent buses with form you can write any name and seats
for city_id, write a number 1 for kathmandu 
2 for pokhara 
3 for chitwan 
4 for dharan 
5 for Butwal
your page must shoq all 5 buses. 
push ut to git hub 
7 submit on canvas
