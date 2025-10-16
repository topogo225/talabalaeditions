<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Document</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" >
    </head>
    <body>
        <h1 ><a href="{{ route('front') }}"  class="text-center text-success text-decoration-none">Achat de ouvrage</a></h1>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.cinetpay.com/seamless/main.js" type="text/javascript"></script>
        <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <script>
            let montant = {{Js::from($montant)   }}
            let description = {{ Js::from($document) }}
            let itemsId = {{ Js::from($items_id) }}
            let custum_name = {{ Js::from($custum_name) }}
            let session_data = {{ Js::from($session_data) }}


            $(document).ready(function() {
                let amount = montant
                let descriptions = description;
                let sommeToPay = amount;
                let custumer_name = custum_name;
                let session = session_data;
                let product_id = itemsId;
                //console.log(product_id);

                checkout(sommeToPay, descriptions,product_id,custumer_name,session);


            })

            function checkout(amountToPay, descriptions,product_id,custumer_name,session) {
                CinetPay.setConfig({
                    apikey: '983356407574c21f3171d98.51492430',//   YOUR APIKEY
                    site_id: '479184',//YOUR_SITE_ID
                    notify_url: 'http://mondomaine.com/notify/',
                    mode: 'PRODUCTION'
                });
                CinetPay.getCheckout({
                    transaction_id: Math.floor(Math.random() * 100000000).toString(),
                    amount: amountToPay,
                    currency: 'XOF',
                    channels: 'ALL',
                    description: descriptions,
                    //Fournir ces variables pour le paiements par carte bancaire
                    customer_name:"Joe",//Le nom du client
                    customer_surname:"Down",//Le prenom du client
                    customer_email: "down@test.com",//l'email du client
                    customer_phone_number: "088767611",//l'email du client
                    customer_address : "BP 0024",//addresse du client
                    customer_city: "Antananarivo",// La ville du client
                    customer_country : "CM",// le code ISO du pays
                    customer_state : "CM",// le code ISO l'état
                    customer_zip_code : "06510", // code postal
                });
                CinetPay.waitResponse(function(data) {
                    if (data.status == "REFUSED") {
                        const url = "https://edition.alerte-info.net/t/api/feedback";

                        const fails_data = {
                            product_id: product_id,
                            author: custumer_name,
                            montant: data.amount,
                            status_payment: data.status,
                            moyen_payment: data.payment_method,
                            operateur_id: data.operator_id,
                            transation_id: Math.floor(Math.random() * 100000000).toString(),
                            payment_date: data.payment_date,
                            session: session
                        }
                        axios.post(url,fails_data)
                        .then(function (response) {
                            console.log(response);
                        })
                        .catch(function (error) {
                            console.log(error);
                        });

                        if (alert("Votre paiement a échoué")) {
                            window.location.reload();
                        }
                    } else if (data.status == "ACCEPTED") {

                        const url = "https://edition.alerte-info.net/api/feedback";

                        const new_data = {
                            product_id: product_id,
                            author: custumer_name,
                            montant: data.amount,
                            status_payment: data.status,
                            moyen_payment: data.payment_method,
                            operateur_id: data.operator_id,
                            transation_id: Math.floor(Math.random() * 100000000).toString(),
                            payment_date: data.payment_date,
                            session: session
                        }
                        axios.post(url,new_data)
                        .then(function (response) {
                            console.log(response);
                        })
                        .catch(function (error) {
                            console.log(error);
                        });

                        if (alert("Votre paiement a été effectué avec succès")) {
                            window.location.reload();

                            setTimeout(() => {
                                window.location.href = "https://edition.alerte-info.net/frontend/compte-client";
                            }, 10000);
                        }
                    }
                });
            }
        </script>
    </body>

</html>
