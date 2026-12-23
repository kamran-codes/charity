<?php require __DIR__ . '/includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Campaigns</title>

<link rel="stylesheet" href="/charity/assets/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


<style>

body {
    background: #f7f7f9;
}

.page-title {
    max-width: 1140px;
    margin: 30px auto 20px;
    padding: 25px;
    color: white;
    background: #e0522f;
    border-radius: 10px;
}

.search-box {
    max-width: 1140px;
    margin: 20px auto 30px;
    display: flex;
    gap: 10px;
}

.search-box input {
    flex: 1;
    height: 45px;
    padding: 10px 15px;
    border: 2px solid orange;
    border-radius: 10px;
    outline: none;
}

.search-box input:focus {
    border-color: #e0522f;
}

.search-box button {
    width: 110px;
    border: none;
    border-radius: 10px;
    background: #e0522f;
    color: white;
    transition: 0.3s;
}

.search-box button:hover {
    background: #c8451f;
    transform: translateY(-2px);
}

.campaign-container {
    max-width: 1140px;
    margin: 30px auto;
}

.campaign-card {
    height: 100%;
    border: none;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
    transition: 0.3s;
}

.campaign-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.campaign-card img {
    width: 100%;
    height: 190px;
    object-fit: cover;
    transition: 0.3s;
}

.campaign-card:hover img {
    transform: scale(1.03);
}

.image-box {
    position: relative;
    overflow: hidden;
}

.status {
    position: absolute;
    top: 10px;
    right: 10px;
    padding: 5px 10px;
    border-radius: 20px;
    background: white;
    font-size: 13px;
}

.card-title {
    font-size: 20px;
    font-weight: bold;
}

.card-text {
    color: #666;
}

.amount {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
}

.donate-btn,
.donate-btn:hover,
.donate-btn:visited,
.donate-btn:focus {
    background: #e0522f;
    color: white;
    border: none;
    text-decoration: none;
    transition: 0.3s;
}

.donate-btn:hover {
    background: #c8451f;
    transform: translateY(-2px);
}

.view-btn {
    transition: 0.3s;
}

.view-btn:hover {
    background: #333;
    color: white;
    transform: translateY(-2px);
}

@media (max-width: 500px) {

    .search-box {
        margin-left: 15px;
        margin-right: 15px;
    }

    .search-box button {
        width: 90px;
    }

}

</style>

</head>


<body>


<div class="page-title">

    <h2>
        <i class="fa-solid fa-hand-holding-heart"></i>
        Active Campaigns
    </h2>

    <p class="mb-0">
        Choose a cause and make a difference today
    </p>

</div>


<div class="search-box">

    <input
        type="text"
        id="search"
        placeholder="Whom do you want to donate to?"
    >

    <button id="searchBtn">

        <i class="fa-solid fa-magnifying-glass"></i>
        Search

    </button>

</div>


<div class="campaign-container">

    <div class="row" id="campaignList"></div>

</div>


<script>

$(document).ready(function(){

    loadCampaigns();
    setInterval(function(){
             loadCampaigns();
    },5000);

    $("#searchBtn").click(function(){

        let search = $("#search").val();

        loadCampaigns(search);

    });


    // Enter key

    $("#search").keyup(function(event){

        if(event.key == "Enter"){

            let search = $("#search").val();

            loadCampaigns(search);

        }

    });


    // Campaigns fetch function

    function loadCampaigns(search = ""){

        $.ajax({

            url:"/charity/config/fetch.php",

            type:"GET",

            data:{
                search:search
            },

            dataType:"json",

            success:function(data){

                $("#campaignList").empty();


                if(data.length == 0){

                    $("#campaignList").html(
                        '<p class="text-muted">No campaigns found.</p>'
                    );

                    return;
                }


                data.forEach(function(campaign){

                    let card = `

                    <div class="col-12 col-sm-6 col-lg-4 mb-4">

                        <div class="card campaign-card">


                            <div class="image-box">

                                <img
                                    src="/charity/${campaign.image_path}"
                                    alt="${campaign.title}"
                                >

                                <span class="status">
                                    ${campaign.status}
                                </span>

                            </div>


                            <div class="card-body">


                                <h3 class="card-title">

                                    ${campaign.title}

                                </h3>


                                <p class="card-text">

                                    ${campaign.description}

                                </p>


                                <div class="amount">


                                    <span>

                                        Raised:

                                        <strong>
                                            ₹${campaign.raised_amount}
                                        </strong>

                                    </span>


                                    <span>

                                        Goal:

                                        <strong>
                                            ₹${campaign.goal_amount}
                                        </strong>

                                    </span>


                                </div>


                                <div class="d-flex gap-2 mt-3">


                                    <a
                                        href="donateform.php?id=${campaign.id}"
                                        class="btn donate-btn btn-sm flex-fill"
                                    >

                                        <i class="fa-solid fa-heart"></i>

                                        Donate

                                    </a>


                                    <button
                                        class="btn btn-outline-secondary view-btn btn-sm flex-fill"
                                    >

                                        <i class="fa-solid fa-eye"></i>

                                        View Details

                                    </button>


                                </div>


                            </div>

                        </div>

                    </div>

                    `;


                    $("#campaignList").append(card);

                });

            },


            error:function(){

                $("#campaignList").html(
                    '<p class="text-danger">Error loading campaigns.</p>'
                );

            }

        });

    }

});

</script>


</body>

</html>

<?php require __DIR__ . '/includes/footer.php'; ?>
