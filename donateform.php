<?php

session_start();


/* ===============================
   LOGIN CHECK
================================ */

if(!isset($_SESSION['user_id'])){

    header("Location: /charity/signin.php");

    exit();

}


$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "charity",
    3307
);


if(!$conn){

    die(
        "Database connection failed: "
        . mysqli_connect_error()
    );

}


/* ===============================
   CAMPAIGN ID CHECK
================================ */

if(!isset($_GET['id'])){

    die("Campaign ID not found");

}


$campaign_id = (int)$_GET['id'];


/* ===============================
   CAMPAIGN FETCH
================================ */

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM campaigns WHERE id = ?"
);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $campaign_id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);


if(!$result){

    die("Query failed");

}


$row = mysqli_fetch_assoc($result);


if(!$row){

    die("Campaign not found");

}


/* ===============================
   USER ID FROM SESSION
================================ */

$user_id = $_SESSION['user_id'];

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>

<title>Make a Donation</title>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


<style>

:root{

--paper:#F6F4EC;
--card:#FFFFFF;
--ink:#20241F;
--ink-soft:#5B5F56;
--line:#D8D2C2;
--teal:#123F38;
--teal-dark:#0B2B26;
--rust:#B5651D;
--rust-dark:#8A4B14;
--danger:#A32D2D;
--success:#16794D;
--radius:10px;

}


*{

box-sizing:border-box;

}


body{

margin:0;
padding:48px 20px;
background:var(--paper);

background-image:linear-gradient(
var(--line) 1px,
transparent 1px
);

background-size:100% 32px;

color:var(--ink);

font-family:
Georgia,
'Times New Roman',
serif;

display:flex;
justify-content:center;

}


.sheet{

width:100%;
max-width:520px;

background:var(--card);

border:1px solid var(--line);

border-radius:var(--radius);

box-shadow:0 1px 0 var(--line);

overflow:hidden;

}


.sheet-head{

background:var(--teal);

color:#F2EFE6;

padding:28px 32px 24px;

}


.sheet-head .eyebrow{

font-family:Helvetica,Arial,sans-serif;

font-size:12px;

letter-spacing:.04em;

color:#B9CFC9;

margin:0 0 6px;

}


.sheet-head h1{

margin:0;

font-size:26px;

font-weight:400;

}


.sheet-head p{

font-family:Helvetica,Arial,sans-serif;

margin:10px 0 0;

font-size:13.5px;

color:#D3E0DB;

line-height:1.5;

}


form{

padding:8px 32px 32px;

}


.row{

padding:18px 0;

border-bottom:1px dashed var(--line);

}


.row:last-of-type{

border-bottom:none;

}


.row-split{

display:flex;

gap:20px;

}


.row-split .field{

flex:1;

}


label{

display:block;

font-family:Helvetica,Arial,sans-serif;

font-size:12.5px;

color:var(--ink-soft);

margin-bottom:8px;

}


.req{

color:var(--rust);

}


input,
select{

width:100%;

font-family:Helvetica,Arial,sans-serif;

font-size:15px;

color:var(--ink);

background:var(--card);

border:1px solid var(--line);

border-radius:6px;

padding:10px 12px;

}


input:focus,
select:focus{

outline:none;

border-color:var(--teal);

box-shadow:
0 0 0 3px rgba(18,63,56,0.12);

}


.amount-wrap{

position:relative;

}


.amount-wrap span{

position:absolute;

left:12px;

top:50%;

transform:translateY(-50%);

font-family:Helvetica,Arial,sans-serif;

color:var(--ink-soft);

font-size:15px;

}


.amount-wrap input{

padding-left:26px;

}


.hint{

font-family:Helvetica,Arial,sans-serif;

font-size:12px;

color:var(--ink-soft);

margin-top:6px;

}


.error{

font-family:Helvetica,Arial,sans-serif;

font-size:12px;

color:var(--danger);

margin-top:6px;

display:block;

min-height:16px;

}


.submit-row{

padding-top:24px;

}


button{

width:100%;

padding:14px 16px;

font-family:Helvetica,Arial,sans-serif;

font-size:15px;

font-weight:600;

color:#F2EFE6;

background:var(--rust);

border:none;

border-radius:6px;

cursor:pointer;

}


button:hover{

background:var(--rust-dark);

}


button:disabled{

opacity:0.6;

cursor:not-allowed;

}


.confirm{

display:none;

font-family:Helvetica,Arial,sans-serif;

font-size:13.5px;

border-radius:6px;

padding:12px 14px;

margin-top:16px;

}


.confirm.success{

color:var(--teal-dark);

background:#E7F0EC;

border:1px solid #C7DBD2;

}


.confirm.error-msg{

color:var(--danger);

background:#FBEAEA;

border:1px solid #E7C4C4;

}


@media(max-width:600px){

body{

padding:20px 10px;

}


.sheet-head{

padding:24px 20px;

}


form{

padding:8px 20px 24px;

}


.row-split{

flex-direction:column;

gap:0;

}

}

</style>

</head>


<body>


<div class="sheet">


<div class="sheet-head">

<p class="eyebrow">

Donation entry

</p>


<h1>

Record a donation

</h1>


<p>

Record your donation for this campaign.

</p>

</div>



<form id="donationForm">


<!-- CAMPAIGN -->

<div class="row">

<div class="field">

<label>

Campaign
<span class="req">*</span>

</label>


<input
type="text"
value="<?php echo htmlspecialchars($row['title']); ?>"
readonly
>


<input
type="hidden"
name="campaign_id"
value="<?php echo (int)$row['id']; ?>"
>

</div>

</div>



<!-- AMOUNT + DATE -->

<div class="row row-split">


<div class="field">

<label>

Amount
<span class="req">*</span>

</label>


<div class="amount-wrap">

<span>₹</span>

<input
type="number"
id="amount"
name="amount"
min="1"
step="0.01"
placeholder="50.00"
>

</div>


<span
id="amountErr"
class="error"
></span>

</div>



<div class="field">

<label>Date</label>


<input
type="date"
id="donated_at"
name="donated_at"
>


<span
id="dateErr"
class="error"
></span>


<p class="hint">

Leave blank to use today's date.

</p>

</div>


</div>



<!-- TRANSACTION ID -->

<div class="row">

<div class="field">

<label>

Transaction ID
<span class="req">*</span>

</label>


<input
type="text"
id="transaction_id"
name="transaction_id"
maxlength="100"
placeholder="txn_9f2c1a4b"
>


<span
id="transactionErr"
class="error"
></span>

</div>

</div>



<!-- STATUS -->

<div class="row">

<div class="field">

<label>

Status
<span class="req">*</span>

</label>


<select
id="status"
name="status"
>

<option value="">
Select status
</option>

<option value="pending">
Pending
</option>

<option value="success">
Success
</option>

<option value="failed">
Failed
</option>

</select>


<span
id="statusErr"
class="error"
></span>

</div>

</div>



<!-- BUTTON -->

<div class="submit-row">

<button
type="submit"
id="submitBtn"
>

Record Donation

</button>


<div
id="confirmMsg"
class="confirm"
></div>

</div>


</form>


</div>



<script>

$(document).ready(function(){


function Amountvalidation(){

let amount=$("#amount").val();


if(amount==""){

$("#amountErr").text(
"Amount is required"
);

return false;

}


if(amount<=0){

$("#amountErr").text(
"Amount must be greater than 0"
);

return false;

}


$("#amountErr").text("");

return true;

}



function Datevalidation(){

let date=$("#donated_at").val();


if(date==""){

$("#dateErr").text("");

return true;

}


let today=new Date()
.toISOString()
.split("T")[0];


if(date>today){

$("#dateErr").text(
"Date cannot be future date"
);

return false;

}


$("#dateErr").text("");

return true;

}



function Transactionvalidation(){

let transaction=
$("#transaction_id").val().trim();


if(transaction==""){

$("#transactionErr").text(
"Transaction ID is required"
);

return false;

}


if(transaction.length<6){

$("#transactionErr").text(
"Minimum 6 characters required"
);

return false;

}


$("#transactionErr").text("");

return true;

}



function Statusvalidation(){

let status=$("#status").val();


if(status==""){

$("#statusErr").text(
"Please select status"
);

return false;

}


$("#statusErr").text("");

return true;

}



$("#amount").on(
"input",
function(){

Amountvalidation();

}
);


$("#donated_at").on(
"change",
function(){

Datevalidation();

}
);


$("#transaction_id").on(
"input",
function(){

Transactionvalidation();

}
);


$("#status").on(
"change",
function(){

Statusvalidation();

}
);



$("#donationForm").submit(
function(e){

e.preventDefault();


let amount=
Amountvalidation();

let date=
Datevalidation();

let transaction=
Transactionvalidation();

let status=
Statusvalidation();


if(
amount==false ||
date==false ||
transaction==false ||
status==false
){

return;

}


$("#submitBtn").prop(
"disabled",
true
);


$.ajax({

url:"/charity/config/donateinsert.php",

type:"POST",

data:$("#donationForm").serialize(),


success:function(response){

$("#confirmMsg")
.removeClass("error-msg")
.addClass("success")
.text(response)
.show();


$("#donationForm")[0].reset();


$("#submitBtn").prop(
"disabled",
false
);

},


error:function(xhr){

$("#confirmMsg")
.removeClass("success")
.addClass("error-msg")
.text("Something went wrong")
.show();


console.log(xhr.responseText);


$("#submitBtn").prop(
"disabled",
false
);

}

});

});

});

</script>


</body>

</html>