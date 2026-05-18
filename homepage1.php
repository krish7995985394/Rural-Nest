<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rural Nest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js" integrity="sha512-6sSYJqDreZRZGkJ3b+YfdhB3MzmuP9R7X1QZ6g5aIXhRvR1Y/N/P47jmnkENm7YL3oqsmI6AK+V6AD99uWDnIw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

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
            background-color:blue;
        }
        
        .feature-card .card-body {
            padding: 1.5rem;
        }
        .feature-card .card-title {
            color: #ffffff;
        }
        .house-card {
            border: none;
            border-radius: 0.375rem;
            text-align: center;
            padding: 20px;
            margin-bottom: 20px;
        }
        .house-card:nth-of-type(1) {
            background-color:green;
            color: #ffffff;
        }
              
        .house-card .icon {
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
        .house-readings {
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
            width:100px;
            border: none;
        }
        .btn-home:hover {
            background-color: #0056b3;
            color: #ffffff;
        }
        .btn-features {
            
            color: #ffffff;
            width:170px;

            border: none;
        }
        .btn-features:hover {
           
            color: #ffffff;
        }
        .btn-works {
           
            color: #ffffff;
            width:200px;

            border: none;
        }
        .btn-works:hover {
            background-color: #1e7e34;
            color: #ffffff;
        }
        .btn-contact {
          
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
background-color:gray;
}
          </style>
</head>
<body>
<header>
    <img src="logo.jpg" alt="Logo" width="110px" height="100px">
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
                                <a class="nav-link navbar-button btn-features" href="upload.php">Upload details</a>
                            </li>
                       <li class="nav-item">
                                <a class="nav-link navbar-button btn-works" href="#why-choose-us?">Why Choose Us</a>
                            </li>
                       <li class="nav-item">
                                <a class="nav-link navbar-button btn-contact" href="#contact-us">Contact </a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link navbar-button btn-logout" href="loginpage1.php">Logout</a>
                            </li>
                                                        
                           
                           
                             
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>


    <header id="home" class="hero-section">
        <div class="container">
            <h1>Rent Your Home </br></br> </h1><br><br><br><br><br>
                   </div>
    </header>

    <section id="features" class="content-section">
        <div class="container">
            <h2 class="text-center">Key Features</h2>
            <div class="row">
                <div class="col-md-3">
                    <div class="card feature-card">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="bi bi-droplet"></i>
                            </div>
                            <h5 class="card-title">Maximize Rental Income</h5>
                            <p class="card-text">We utilize market research and strategic pricing to ensure you receive the best possible rent,keeping your property competative and desirable</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card feature-card">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="bi bi-lightning-charge"></i>
                            </div>
                            <h5 class="card-title">Hassle Fee Tenant Management</h5>
                            <p class="card-text">From background checks to lease agreements,we handle all tenant related tasks,so you don't have to worry about the day to day details</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card feature-card">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <h5 class="card-title">24/7 maintainance support</h5>
                            <p class="card-text">our dedicated maintenance team is on call around the clock to handle any issue that arises,ensuring your property remains in excellence shape</p>
                        </div>
                    </div>
                </div>
                 <div class="col-md-3">
                    <div class="card feature-card">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="bi bi-lightning-charge"></i>
                            </div>
                            <h5 class="card-title">Detailed Financial Reporting</h5>
                            <p class="card-text">Stay in form of with our transparent financial reporting providing you with a clear,view of your property performance and probability </br></br></p> 
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="house-info" class="house-readings">
        <div class="container">
            <h2 class="text-center">why choose us ?</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="card house-card">
                        <div class="card-body">
                            <div class="icon">
                                <i class="bi bi-droplet-half"></i>
                            </div>
                            <h5 class="card-title">Expertise you can Trust:</h5>
                            <p class="card-text">As we understand the challenges and rewards of being a proerty owner, our team is committed to providing the highest level of service , ensuring your investment is protected and yours tenants are satisfied</p>
                                                    </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card house-card">
                        <div class="card-body">
                            <div class="icon">
                                <i class="bi bi-sun"></i>
                            </div>
                            <h5 class="card-title">Personalized Service:</h5>
                            <p class="card-text">we know that every property is unique.that's why we offer customized management plans taibred to meet your specific needs and goals </br>
</br></br></p>
                       </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card house-card">
                        <div class="card-body">
                            <div class="icon">
                                <i class="bi bi-cloud-drizzle"></i>
                            </div>
                            <h5 class="card-title">Peace of Mind:</h5>
                            <p class="card-text"> our comprehensive management services allow you to enjoy the benefits of property ownership without the stress.let us  handle the details,so you can focus on what matters most to you </br></br> </p>
                            
                        </div>
                    </div>
                </div>
            </div>
<br><br>
        </div>
</section>
    

    
          <div id="appPortal"></div>
          <div id="modal-root"></div>
<div id="termsown">
          <div class="font-semi-bold heading-1" style="text-align:center"><h3>Terms &amp; Conditions</h3></div><div class="heading-7">Last Updated on 30 Aug, 2024</div><div class="nb_3MNyu"><div class="nb2E6qS"><div class="nb_pwMCS">1<!-- -->.</div><div><div class="heading-6 font-semi-bold">DEFINITIONS</div><span><div>Unless otherwise specified, the capitalized terms shall have the meanings set out below: </div>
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
</div></setion>
<section id="house-info" class="house-readings">
        <div class="container">
            <h2 class="text-center"style="color:red">Contact us</h2>
            <div class="row">
                <div class="col-md-3">
                    <div class="card contact-card">
                        <div class="card-body">
                            <div class="icon">
                                <i class="bi bi-droplet-half"></i>

                            </div>
                            <div class="icon"> <i class="fa-solid fa-user"></i></div>
                           <pre>   
                            <p class="contact-text">Name:Krishna Sai</p>
                            <p class="contact-text">ph no:79959 85394</p></pre>

                              
                       </div>
                    </div>
                </div>
               <div class="col-md-3">
                    <div class="card contact-card">
                        <div class="card-body">
                            <div class="icon">
                                <i class="bi bi-sun"></i>
                            </div>
                            <div class="icon"><i class="fa-solid fa-user"></i></div>
                             <pre>
                            <p class="contact-text">Name:Mohana Sai</p>
                             <p class="contact-text">ph no:9603742055</p>
</pre>
                       </div>
                    </div>
                </div>
 <div class="col-md-3">
                    <div class="card contact-card">
                        <div class="card-body">
                            <div class="icon">
                                <i class="bi bi-sun"></i>
                            </div>
                            <div class="icon"><i class="fa-solid fa-user"></i></div>
                             <pre>
                            <p class="contact-text">Name:Lowkya Daram</p>
                             <p class="contact-text">ph no:83745 53540</p>
</pre>
                       </div>
                    </div>
                </div>
 <div class="col-md-3">
                    <div class="card contact-card">
                        <div class="card-body">
                            <div class="icon">
                                <i class="bi bi-sun"></i>
                            </div>
                            <div class="icon"><i class="fa-solid fa-user"></i></div>
                             <pre>
                            <p class="contact-text">Name:Lingamallu srija</p>
                             <p class="contact-text">ph no:92912 49900</p>
</pre>
                       </div>
                    </div>
                </div>
 </section>

   <footer class="footer">
        <div class="container">
            <p>&copy; Rural Nest. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>