
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rural Nest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <style>
        .gap{
padding:20px;
}
  
            body {
            font-family: Arial, sans-serif;
      color: #4a58b9;
        }
 header {      background-color: #007BFF;
            color: #fff;
            padding: 15px 20px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-radius:10px; 

        }

               .navbar {
            background-color:white;
           margin-right:0px;
           display:flex;

          
        }
        .navbar-nav .nav-link {
            color: #ffffff;
            transition: color 0.3s ease-in-out, background-color 0.5s ease-in-out;
        }
        .navbar-nav .nav-link:hover {
            color:red;
            background-color: rgba(0, 0, 0, 0.1);
        }
        .navbar-brand {
            color: red;
            transition: color 0.3s ease-in-out;
                        align-items: center;
        }
        .navbar-brand:hover {
            color: #cfd4da;
        }
        .navbar-grid {
           background-color: #0056b3;
          
            border-radius:10px; 
            text-align:center;

        }
                .hero-section {
            background: url('ruralnest3.jpg') no-repeat;
            background-size: cover;
            padding: 100px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 2;
        }
        .hero-section img {
            filter: blur(5px);
            -webkit-filter: blur(5px);
            z-index: 0;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .hero-section h1 {
            font-size: 4rem;
            color:black;
                       padding: 20px;
            border-radius: 0.375rem;
            margin: 0;
            text-shadow: 3px 3px 6px rgba(15, 86, 35, 0.8);
            transition: transform 0.3s ease, color 0.3s ease;
            position: relative;
            z-index: 2;
        }
        .hero-section h1:hover {
            transform: scale(1.05);
            color: #d3d3d3;
        }
                }
        .hero-section p:hover {
            color: #d3d3d3;
        }
        .content-section {
            padding: 40px 0;
        }
        .content-section h2 {
            margin-bottom: 20px;
        }
        .card {
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            overflow: hidden;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }
        .card img {
            width: 100%;
            height: auto;
            transition: transform 0.3s ease, filter 0.3s ease;
        }
        .card:hover img {
            transform: scale(1.1);
            filter: brightness(0.9);
        }
        .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            transform: translateY(-10px);
        }
        .feature-card {
            border: none;
            border-radius: 0.375rem;
            color: #ffffff;
        }
        .feature-card:nth-of-type(1) {
            background-color: #17a2b8;
        }
        .feature-card:nth-of-type(2) {
            background-color: #28a745;
        }
        .feature-card:nth-of-type(3) {
            background-color: #ffc107;
        }
        .feature-card .card-body {
            padding: 1.5rem;
        }
        .feature-card .card-title {
            color: #ffffff;
        }
        .sensor-card {
            border: none;
            border-radius: 0.375rem;
            text-align: center;
            padding: 20px;
            margin-bottom: 20px;
        }
        .sensor-card:nth-of-type(1) {
            background-color: #39dea2;
            color: #ffffff;
        }
        .sensor-card:nth-of-type(2) {
            background-color: #ffc107;
            color: #ffffff;
        }
        .sensor-card:nth-of-type(3) {
            background-color: #28a745;
            color: #ffffff;
        }
        .sensor-card .icon {
            font-size: 3rem;
        }
        .footer {
            background-color: #007BFF;
            color: #fff;
            text-align: center;
            padding: 10px;
            position: relative;
            bottom: 0;
            width: 100%;

        }
        .footer p {
                       padding: 10px;
            border-radius: 0.375rem;
            display: inline-block;
        }
        .sensor-readings {
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 0.375rem;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .progress-bar {
            height: 1.5rem;
            transition: width 0.6s ease;
        }
        .progress {
            height: 1.5rem;
            margin-top: 10px;
        }
        .navbar-button {
            border-radius: 0.375rem;
            padding: 10px 20px;
            margin: 5px;
            font-size: 1rem;
            text-transform: uppercase;
            font-weight: bold;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        .btn-home {
            
            color: #ffffff;
            border: none;
        }
        .btn-home:hover {
            background-color: #0056b3;
            color: #ffffff;
        }
        .btn-features {
            width : 200px;
            color: #ffffff;
            border: none;
        }
        .btn-features:hover {
             
            color: black;
        }
        .btn-works {
             width : 150px;
            color: #ffffff;
            border: none;
        }
        .btn-works:hover {

            background-color: black;
            color: black;
        }
        .btn-contact {
            width : 150px;
            color: #ffffff;
            border: none;
        }
        .btn-contact:hover {
            background-color: #e0a800;
            color: #ffffff;
        }
        .btn-logout {
            background-color: red;
            color: #ffffff;
            border: none;
        }
        .btn-logout:hover {
            background-color: #c82333;
            color: #ffffff;
        }
  
   #termsown{

color:white;
font-size:15px;
background-color: gray;
}
          </style>
</head>
<body>
<header>
    <img src="logo.jpg" alt="Logo" width="115px" height="100px">
    </header>
<nav class="navbar navbar-expand-sm navbar-light">
        <div class="container-fluid navbar-grid">
            <div class="row w-150">
                <div class="col-md-6 d-flex  align-items-center">
                    <a class="navbar-brand" href="#">
                    <font size="5" color="black"></font>
                    </a>
                </div>
                 <div class="col-md-6  justify-content-center">
                    <div class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </div>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-auto">  
                    <li class="nav-item">
                                <a class="nav-link navbar-button btn-home" href="#home">Home</a>
                            </li>
                     <li class="nav-item">
                                <a class="nav-link navbar-button btn-features" href="findrentals.php">Find rentals</a>
                            </li>
                       <li class="nav-item">
                                <a class="nav-link navbar-button btn-works" href="#how-it-works">How It Works</a>
                            </li>
                       <li class="nav-item">
                                <a class="nav-link navbar-button btn-contact" href="#contact">Contact</a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link navbar-button btn-logout" href="loginpage2.php">Logout</a>
                            </li>
                             
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>


    <header id="home" class="hero-section">
        <div class="container">
            <h1>Find Your Home </br></br></br></br> </h1><br><br><br><br><br><br><br>
                   </div>
    </header>

    <section id="features" class="content-section">
        <div class="container">
            <h2 class="text-center">Explore Our Listing</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="card feature-card">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="bi bi-droplet"></i>
                            </div>
                            <h5 class="card-title">Detailed Listing:</h5>
</br>
                            <p class="card-text">Explore homes with high quality images and comprehensive property description from the comfort of your location </br></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="bi bi-lightning-charge"></i>
                            </div>
                            <h5 class="card-title">Transparent pricing&No Hidden Fees:</h5>
                            <p class="card-text">Stright Forward pricing with no hidden costs,allowing you to plan your budgetwith confidence</p>
</br>

                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <h5 class="card-title">verified Listing:</h5>
                            <p class="card-text">We only feature properties that have been throughly ensuring that what you see online matchus what you'll see in persons</p>
</br>

                        </div>
                    </div>
                </div>
                           </div>
        </div>
    </section>

    <section id="sensor-info" class="sensor-readings">
        <div class="container">
            <h2 class="text-center">Why To Trust Uss ?</h2>
            <div class="row">
                <div class="col-md-3">
                    <div class="card sensor-card">
                        <div class="card-body">
                            <div class="icon">
                                <i class="bi bi-droplet-half"></i>
                            </div>
                            <h5 class="card-title">Advanced Search Features :</h5>
                            <p class="card-text">Easily filter proerties based on location,number of bedrooms and more,using our intutive search tool</p>
                          </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card sensor-card">
                        <div class="card-body">
                            <div class="icon">
                                <i class="bi bi-sun"></i>
                            </div>
                            <h5 class="card-title">Commitment to quality :</h5>
                            <p class="card-text">we maitain high standards for every aspect of our service ensuring that our seamless,reliable and of high quality </br>
</br></br></p>
                       </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card sensor-card">
                        <div class="card-body">
                            <div class="icon">
                                <i class="bi bi-cloud-drizzle"></i>
                            </div>
                            <h5 class="card-title">Search Transaction :</h5>
                            <p class="card-text"> Your personal and financial information is handled with the highest level of secusy to protect your data at every steps </br></br> </p>
                            
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card sensor-card">
                        <div class="card-body">
                            <div class="icon">
                                <i class="bi bi-sun"></i>
                            </div>
                            <h5 class="card-title">Customer-Centric Approach :</h5>
                            <p class="card-text">your satisfaction is our top priority,our dedicated support team is always here to help offering personalized assistace need it</br>
</br></br></p>
                       </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="how-it-works" class="content-section">
        <div class="container">
            <h2 class="text-center">How Ruralnest Works</h2>
            
            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                               <div class="card-body">
                            <h5 class="card-title">Location-Based Search</h5>
                             
                            <p class="card-text">As soon as you open our app it detects your current location to show you the available rental houses nearby</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        
                        <div class="card-body">
                            <h5 class="card-title">Browse Listings</h5>
                            <p class="card-text">Filter your search from your location, complete with photos,descriptions and various criteria such as price,type of property </p>
                        </div>

                    </div>
                </div>
<div class="col-lg-6">
                   
                    <div class="card">
                               <div class="card-body">
                            <h5 class="card-title">Detailed Information</h5>
                             
                            <p class="card-text">click on any listing to get detailed information about the property, it helps youto find exactly what you're looking for</p>
                                           </div>
                </div>
               </div>
               
               <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Contact the Owner</h5>
                            <p class="card-text">Once you have found a home you're interested in.simply top the contact to get in touch with the owner directly </p>
                        </div>
                      </div>
                    </div>
<div>
</br></br>
</div>
          <div id="appPortal"></div>
          <div id="modal-root"></div>
<div id="termsown">
          <div class="font-semi-bold heading-1" style="text-align:center"><h3>Terms &amp; Conditions</h3></div><div class="heading-7">Last Updated on 30 Aug, 2024</div><div class="nb__3MNyu"><div class="nb__2E6qS"><div class="nb__pwMCS">1<!-- -->.</div><div><div class="heading-6 font-semi-bold">DEFINITIONS</div><span><div>Unless otherwise specified, the capitalized terms shall have the meanings set out below: </div>
        <div><span class="font-semi-bold">Account</span> means and includes the account created on the Site, by the User, in accordance with the terms of the Agreement, registered with and approved by RuralNest.</div>
        <div><span class="font-semi-bold">Agreement</span> means and includes the Terms and Conditions, Privacy Policy and any other such terms and conditions that may be mutually agreed upon between RuralNest and the User in relation to the Services.</div>
        <div><span class="font-semi-bold">Applicable Law</span> means and includes any statute, law, regulation, sub-ordinate legislation, ordinance, rule, judgment, rule of law, order (interim or final), writ, decree, clearance, Authorizations, approval,  directive, circular guideline, policy, requirement, code of practice or guidance note, or other governmental, regulatory, statutory, administrative restriction or any similar form of decision, or determination by, or any interpretation or administration of any of the foregoing by, any statutory or regulatory authority or government agency or any other authority, in each case having jurisdiction over the subject matter of this Agreement.</div>
        <div><span class="font-semi-bold">Broker</span> means and includes all brokers, channel partners, sales agencies and other third parties who/ which negotiate or act on behalf of one person in a transaction of transfer including sale, purchase, leave and license, lease or such other form of transfer in relation to a plot, apartment or building, as the case may be, including marketing and promotion of such plot, apartment or building, for remuneration or fees or any other charges for his services whether as commission or otherwise and incudes a person who introduces, through any medium, prospective parties to each other for negotiations and includes property dealers, brokers, middlemen by whatever name called and real estate agent as defined under the Real Estate (Regulation and Development) Act, 2016.</div>
        <div><span class="font-semi-bold">Computer Virus</span> means and includes any computer instruction, information, data or programme that destroys, damages, degrades or adversely affects the performance of a computer resource or attaches itself to another computer resource and operates when a programme, data or instruction is executed or some other event takes place in that computer resource.</div>
        <div><span class="font-semi-bold">Confidential Information</span> means and includes all information that is not in the public domain, in spoken, printed, electronic or any other form or medium, relating directly or indirectly to, the assets, business processes, practices, methods, policies, subscription plans, publications, documents, research, operations, services, strategies, techniques, agreements, contracts, terms of agreements, transactions, potential transactions, negotiations, pending negotiations, know-how, trade secrets, computer programs, computer software, applications, operating systems, software design, web design, work-in-process, databases, manuals, records and reports, articles, systems, material, sources of material, supplier identity and information, vendor identity and information, User identity and information, financial information, results, accounting information, accounting records, legal information, marketing information, advertising information, pricing information, credit information, developments, internal controls, security procedures, graphics, drawings, sketches, sales information, costs, formulae, product plans, designs, ideas, inventions, original works of authorship, discoveries and specifications, of RuralNest and/or affiliates or their respective businesses, or any existing or prospective customer, supplier, investor or other associated third party, or of any other person or entity that has entrusted information to RuralNest in confidence.</div>
        <div><span class="font-semi-bold">Content</span> means and includes any information all data and information on the Site.</div>
        <div><span class="font-semi-bold">Government Authority</span> means and includes any government, any state or other political subdivision thereof, any entity exercising executive, legislative, judicial, regulatory or administrative functions of or pertaining to government, or any other government authority, agency, department, board, commission or instrumentality or any political subdivision thereof, and any court, tribunal or arbitrator(s) of competent jurisdiction, and, any Government or non-Government self-regulatory organization, agency or authority; having jurisdiction over the Agreement and the Services  contemplated under the Agreement.</div>
        <div><span class="font-semi-bold">Information Technology Act</span> means the Information Technology Act, 2000.</div>
        <div><span class="font-semi-bold">Intellectual Property</span> means and includes patents, inventions, know how, trade secrets, trademarks, service marks, designs, tools, devices, models, methods, procedures, processes, systems, principles, algorithms, works of authorship, flowcharts, drawings, and other confidential and proprietary information, data, documents, instruction manuals, records, memoranda, notes, user guides, ideas, concepts, information, materials, discoveries, developments, and other copyrightable works, and techniques in either printed or machine-readable form, whether or not copyrightable or patentable, each of which is not in the public domain or would by its very nature fall within public domain.</div>
        <div><span class="font-semi-bold">Intellectual Property Rights</span> mean and include (a) all right, title, and interest under including but not limited to patent, trademark, copyright under the Patents Act, 1970, Trademarks Act, 1999 and Copyright Act, 1957 respectively; any statute or under common law including patent rights; copyrights including moral rights; and any similar rights in respect of Intellectual Property, anywhere in the world, whether negotiable or not; (b) any licenses, permissions and grants in connection therewith; (c) applications for any of the foregoing and the right to apply for them in any part of the world; (d) right to obtain and hold appropriate registrations in Intellectual Property; (e) all extensions and renewals thereof; (f) causes of action in the past, present or future, related thereto including the rights to damages and profits, due or accrued, arising out of past, present or future infringements or violations thereof and the right to sue for and recover the same; (g) any Confidential Information.</div>
        <div><span class="font-semi-bold">RuralNest</span> means and includes RuralNest Technologies Solutions Private Limited, a company incorporated under the Companies Act, 2013 having its registered office at Bengaluru, India including its officers, directors, employees and representatives along with its Site.</div>
        <div><span class="font-semi-bold">Privacy Policy</span> means and includes the privacy policy of RuralNest more particularly described in Section II.</div>
        <div><span class="font-semi-bold">Prohibited Conduct</span> means and includes the User’s use of the Service in contravention of the Agreement and Applicable Law; violation of or the abetment of violation of third party rights; infringement or misappropriation of RuralNest’s or any persons Intellectual Property Right; attempt to gain or assist another person/ User to gain unauthorized access to the Site and/or Services or its related systems or networks; create internet links to the Site or "frame" or "mirror" any content on any other server or wireless or Internet-based device; act of sending spam, duplicated or unsolicited messages; usage or storage of obscene, threatening, libellous, or otherwise unlawful or tortious material, including material harmful to children or in violation of third party privacy rights leading to harassment, annoyance, anxiety or inconvenience to any person; modify or make derivative works based upon the Service and/or impersonation in relation to  any person or entity, claiming a false affiliation, accessing any other Account without permission, or falsely representing User Information.</div>
        <div><span class="font-semi-bold">Registration Data</span> means and includes the mobile number, e-mail address, username and such other particulars and/or information as may be required by RuralNest and supplied by the User on initial application and subscription.</div>
        <div><span class="font-semi-bold">Personal Information</span> means and includes details of Aadhaar Card, PAN Card, biometric information, financial information such as bank account, debit card, credit card details and such other sensitive information, of the User, and/or concerned person which personally identifies such User and/or person.</div>
        <div><span class="font-semi-bold">Services</span> means and includes the services provided by RuralNest within the territory of India to the User of the Site and shall include the provision of (a) connecting tenants and owners to find each other without paying any brokerage, (b) services to the Users who wish to post their listings for the purposes of renting  their property, (c) services to the Users who wish to secure/buy a property through the Site, (d) services to the Users pertaining to paperwork and documentation processing, relating to lease agreement registration, bank franking, police verification and society approvals with regard to the rental property listed on its website. (e) services to those who wish to purchase advertisement space of their products or services on the Site, (f) services to the Users who wish to receive advertisements and promotional messages on the Site and through e-mails and text messages, (g) providing residents with a building specific network to enable interaction with neighbours for sharing knowledge of the neighbourhood, (h) services to the Users allowing them to pay rental money to the other Users through the Site using third party payment gateways, (i) connecting the Users to various Third Party Service Providers for the provision of other related services.</div>
        <div><span class="font-semi-bold">Site</span> means and includes the website owned, operated and managed by RuralNest Technologies Solutions Private Limited at the URL www.RuralNest.in (www.RuralNest.com), www.RuralNesthood.com and also includes the mobile application owned, operated and managed by RuralNest Technologies Solutions Private Limited.</div>
        <div><span class="font-semi-bold">Terms and Conditions</span> means and includes the terms and conditions contained in the Agreement more particularly set out in Section I.</div>
        <div><span class="font-semi-bold">Third Party Service Provider</span> means and includes any service provider with whom RuralNest has an agreement for the purposes of making services in addition to the Services available for the User.</div>
        <div><span class="font-semi-bold">User</span>means any person who accesses the Site or avails Services on the Site for the purposes of hosting, publishing, sharing, transacting, displaying or uploading information or views and whether as a tenant or as an owner looking for potential tenants includes other persons jointly participating in using the Site.</div>
</div><div><div class="heading-6 font-semi-bold">RIGHTS OF RuralNest</div><span><div>i. RuralNest, at all times, reserves the right, to reject or disable an Account in the event of the User’s violation of any Applicable Law or anything done by the User in contravention of this Agreement and including but not limited for any other reason in relation to the safe and secure operation of the Site.</div>
      <div>ii. Subject to Applicable Law, RuralNest has an internal infrastructure in order to conduct a background check and verification of the User Information and the Account in order to ensure that the Brokers are not registering themselves on the Site. In the event, a User is detected as a Broker, RuralNest has the right to reject or disable such Account without cause. </div>
      <div>iii. RuralNest has the right to modify, suspend or terminate all or any part of the Services including its features, structure, fees and layout, and/or suspend or deactivate, whether temporarily or permanently, the User Account and/or User’s access to the Site, at any time, without any prior notice to the User. </div>
      <div>iv. RuralNest shall endeavor to provide the User an advance notice, without any obligation to do so, of any suspension or deactivation of the Site for the purposes of repair, any inspection or testing by a Government Authority, or for maintenance, upgradation, testing or any other reason as RuralNest may deem fit. RuralNest shall use its best efforts to rectify any disruption of or rectify an error on the Site and restore regular operations of the Site.</div>
      <div>v. RuralNest has the right to issue notifications, confirmations and other communications to the User, on the Site, through e-mail, text message or any other form as may be agreed to by the User and/or send promotional or other relevant information in relation to the Services to the User. RuralNest may also send users occasional e-mail bulletins unless the Users have opted not to receive these e-mails. These e-mails may also contain neighborhood information, tips and suggestions or any other offer provided by third party. RuralNest does not take any responsibility of the validity of any of these offers. The Users shall have the right to unsubscribe from receiving any such notifications or promotional information at any time by sending a mail to hello@RuralNest.in.</div></span></div></div>
                
</div>
                  </section>
     <footer class="footer">
        <div class="container">
            <p>&copy; Rural Nest. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>