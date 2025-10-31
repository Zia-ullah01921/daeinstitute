@extends('layouts.app')
@section('constant')

<section class="trades-header text-center py-5">
    <h1>BTTE Courses & Diplomas</h1>
    <p>Explore our wide range of professional courses and diplomas across various categories.</p>
</section>

<section class="trades-container container my-5">

    <!-- Diploma / Course -->
    <div class="category">
        <h2>Diploma / Course</h2>
        <div class="courses-grid">
            @php
                $diplomaCourses = [
                    "DIPLOMA IN WIND SCREEN FITTING & REPAIRING",
                    "Bricks Mason",
                    "Bricks Layers",
                    "Plumbing (Cum Solar Water Heating Technology)",
                    "Concreter",
                    "Tile Fixing and Cutting",
                    "Wall and floor Tiler",
                    "Fashion Designer",
                    "Business Studies",
                    "Diploma of Plaster",
                    "ITI Electrician",
                    "Welding TIG, GAS, GTAW, SMAW, FCAW, Pipe",
                    "CCTV Operator",
                    "CCTV Technician",
                    "English Language Course",
                    "English Level 1",
                    "English Level 2",
                    "English Level B1",
                    "English Level A1"
                ];
            @endphp
            @foreach($diplomaCourses as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

    <!-- Diploma of Associate Engineer -->
    <div class="category mt-5">
        <h2>Diploma of Associate Engineer</h2>
        <div class="courses-grid">
            @php
                $associateCourses = [
                    "Civil","Mechanical","Electrical","Electronics","Telecom",
                    "Oil & Gas","Architecture","Plumbing","Civil Lab","Petrelumn",
                    "Information Technology","Civil Construction","Surveying","Auto Diesel"
                ];
            @endphp
            @foreach($associateCourses as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

    
</section>


<section class="trades-container container my-5">

    <!-- Banking Courses -->
    <div class="category">
        <h2>Banking Courses (38)</h2>
        <div class="courses-grid">
            @php
                $bankingCourses = [
                    "Accounting & Finance","Banking & Finance","Banking Management","Business & Accounting",
                    "Business & Information Technology","Business Accounting & Finance","Business Feasibility Reports",
                    "Business Studies","Combined Studies","Commercial Banking","Commercial Banking & Stock Exchange",
                    "Commercial Landing","Computerized Accounting (Peachtree, QuickBooks & Tally)","Consumer Lending",
                    "Corporate Auditing","Corporate Finance","Cost & Management Accounting","Entrepreneurship Development",
                    "Equality Financing","Financial Accounting","Financial Management","General Banking",
                    "General Banking Financial Management","Income Tax & Sale Tax","International Banking & Finance",
                    "Islamic Banking","Islamic Syndicate Financing","Managerial Accounting","Managerial Finance",
                    "Micro Financing","Money, Banking & Finance","Personal Banking","PGD – Accounting & Finance",
                    "Risk Management","Specialization in Finance","Syndicate Financing","Takaful (Islamic Insurance)",
                    "Working Capital Management"
                ];
            @endphp
            @foreach($bankingCourses as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

    <!-- Business Administration & Management -->
    <div class="category mt-5">
        <h2>Business Administration & Management (79)</h2>
        <div class="courses-grid">
            @php
                $businessCourses = [
                    "ACCOUNTING MANAGEMENT","ADVANCED BUSINESS ADMINISTRATION","ADVANCED DIPLOMA IN INTERNATIONAL ECONOMICS",
                    "ADVANCED ECONOMICS","ADVANCED PROJECT MANGEMENT","BRAND MANAGEMENT","BUSINESS ACCOUNTING",
                    "BUSINESS ADMINISTRATION","BUSINESS COMMUNICATION","BUSINESS MANAGEMENT","BUSINESS MANAGEMENT & INDUSTRIAL ECONOMICS",
                    "BUSINESS ORGANIZATION & MANAGEMENT","BUSINESS PLANNING","BUSINESS STUDIEST","COMPETENCY BASED MANAGEMENT DEVELOPMENT",
                    "COMPETENCY BASED REWARD MANAGEMENT","CREDIT MANAGEMENT","CRIMINAL JUSTICE","DEVELOPMENT PSYCHOLOGY",
                    "DEVELOPMENT STUDIES","DIPLOMACY","E-BUSINESS MANAGEMENT","EFFECTIVE BUSINESS COMMUNICATIONS & ROLE OF INFORMATION TECHNOLOGY",
                    "EFFECTIVE STRATEGIC & INVESTMENT MANAGEMENT","ENERGY MANAGEMENT","ENVIRONMENT LEGISLATION & POLICY",
                    "FACILITIES MANAGEMENT SYSTEMS","FACILITY MANAGEMENT SYSTEMS","FINANCIAL INSTITUTIONS MANAGEMENT","FINANCIAL MANAGEMENT & INVESTMENT",
                    "FISHERY MANAGEMENT","FUMIGATION FOR INSECT CONTROL MANAGEMENT","GENERAL MANAGEMENT","GLOBAL POSITIONING SYSTEM",
                    "GLOBALIZATION & MANAGEMENT","HUMAIN RESOURCE INFORMATION SYSTEMS","HUMAN RIGHTS","INFORMATION MANAGEMENT","INTERNATIONAL BUSINESS",
                    "INTERNATIONAL BUSINESS MANAGEMENT","INTERNATIONAL HUMAN RESOURCE MANAGEMENT","INVESTMENT MANAGEMENT","JANITORIAL MANAGEMENT/ SANITATION",
                    "KNOWLEDGE MANAGEMENT","LEADERSHIP & MOTIVATION","MANAGEMENT CONTROL","MANAGEMENT FOR MANAGERS/EXECUTIVES",
                    "MANAGERIAL ECONOMICS & ORGANIZATIONAL ARCHITECTURE","MANAGING & STRATEGIC MANAGEMENT","MARKET RELATIONS","MEDIATION & NEGOTIATION",
                    "MONEY MANAGEMENT","NEW ERA INVESTMENT PLANNING & MANAGEMENT","OFFICE ADMINISTRATION","OPERATIONS MANAGEMENT",
                    "PAKISTAN DEVELOPMENT STUDIES","PERSONNEL MANAGEMENT","POLLUTION MANAGEMENT","PRODUCT DEVELOPMENT MANAGER",
                    "PRODUCTION & OPERATION MANAGEMENT","PRODUCTION PLANNING & INVENTORY MANAGEMENT","PROJECT MANAGEMENT FOR BUSINESS & TECHNOLOGY",
                    "PROPERTY INVESTMENT","QUALITY & REWARD MANAGEMENT","RETAIL MANAGEMENT","RURAL & URBAN DEVELOPMENT",
                    "STRATEGIC BRAND MANAGEMENT","STRATEGIC MANAGEMENT","SUPPLY CHAIN MANAGEMENT STRATEGY & PLANNING","TAXATION MANAGEMENT",
                    "THE CALL CENTER MANAGEMENT","TRAINING & DEVELOPMENT MANAGEMENT","UNDERSTANDING ORGANIZATIONAL CONTEXT","UNIVERSITY MANAGEMENT",
                    "WAREHOUSE MANAGEMENT","WAREHOUSING & MATERIAL HANDLING","WASTE WATER MANAGEMENT","WHOLESALING MANAGEMENT","WOMEN DEVELOPMENT"
                ];
            @endphp
            @foreach($businessCourses as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

</section>

<section class="trades-container container my-5">

    <!-- Certified Financial Analyst & Treasury Management -->
    <div class="category">
        <h2>CERTIFIED FINANCIAL ANALYST & TREASURY MANAGEMENT (53)</h2>
        <div class="courses-grid">
            @php
                $cfaCourses = [
                    "ACCOUNTS MANAGEMENT","ADVANCED ACCOUNTING","AUDIT & ACCOUNTS MANAGEMENT","BOOK KEEPING",
                    "BUSINESS & FINANCE MANAGEMENT","BUSINESS ACCONTING & INFORMATION TECHNOLOGY","BUSINESS ACCOUNTING & FINANCE",
                    "CERTIFIED MANAGEMENT ACCOUNTING","COMMERCIAL BANKING & FINANCE","COMMERCIAL BANKING & STOCK EXCHANGES",
                    "COMPUTERIZED ACCOUNTING PROGRAM","COMPUTRIZED ACCOUNTING","CONTRAT LAW","CRIMINAL LAW CONTENTS",
                    "ECONOMICS (PRINCIPLES & PRACTICES)","EMPLOYEE TRAINING & DEVELOPMENT","ENTERPRENEURSHIP","FINANCIAL ANALYST",
                    "FINANCIAL MARKET MANAGEMENT","FINANCIAL MARKETS","FINANCIAL PLANNING IN BUSINESS PLANNING","GENERAL INSURANCE",
                    "INFORMATION TECHNOLOGY & LIBRARY INFORMATION SCIENCES","INSURANCE MANAGEMENT","INTELLECTUAL PROPERTY RIGHTS",
                    "INTERNAL AUDITING","INTRODUCTION TO TOTAL QUALITY","ISLAMIC BANKING & FINANCE","ISLAMIC INSURANCE & TAKAFUL",
                    "ISLAMIC INSURANCE MANAGEMENT & TAKAFUL","ISO 9001 QMS QUALITY MANAGEMENT SYSTEM","LABOR LAWS MANAGEMENT",
                    "MANAGEMENT & FINANCE","MANAGERIAL & FINANCIAL ACCOUNTING","MANAGERIAL EFFECTIVENESS","MANAMGEMENT POLICY & STRETEGY",
                    "MARKETING ANALYST & RESEARCHER","MONEY & BANKING","MULTINATIONAL FINANCIAL MANAGEMENT","PERFORMANCE MANAGEMENT",
                    "PORTFOLIO MANAGEMENT","QUALITY A CRITICAL INTRODUCTION","QUALITY ASSURANCE / QUALITY CONTROL QA/QC","QUANTITATIVE METHODS",
                    "RISK MANAGEMENT & INSURANCE","STRATEGIC FINANCIAL MANAGEMENT","STRESS MANAGEMENT","SYSTEMATIC INVESTMENT MANAGEMENT",
                    "THE E-BUSINESS REVOLUTION","THE POLITICS OF THE COMMON LAW","THE WTO & THE MULTILATERAL TRADING SYSTEMS","TOTAL QUALITY MANAGEMENT",
                    "TREASURY & FOREX MANAGEMENT"
                ];
            @endphp
            @foreach($cfaCourses as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

    <!-- Certified Professional Management Programs -->
    <div class="category mt-5">
        <h2>CERTIFIED PROFESSIONAL MANAGEMENT PROGRAMS (75)</h2>
        <div class="courses-grid">
            @php
                $cpmpCourses = [
                    "AGRICULTURE ENGINEERING","BUSINESS ACCOUNTING & FINANCE","BUSINESS ACOOUNTING & FINANCE","BUSINESS ADMINISTRATION",
                    "CHILD PROTECTION","CIVIL ENGINEERING CONSTRUCTION","CLINICAL PSYCHOLOGY","COMMERCIAL BANKING","COMPUTER SCIENCE",
                    "COMPUTER SYSTEMS & NETWORK TECHNOLOGY","CONFLICT MANAGEMENT","CONSTRUCTION MANAGEMENT","CORPORATE FINANCE","CRIMINAL JUSTICE",
                    "DEVELOPMENT STUDIES","ECONOMICS & FINANCE","ELECTRICAL & ELECTRONIC ENGINEERING","ELECTRICAL ENGINEERING","ENVIRONMENTAL MANAGEMENT",
                    "FASHION DESIGNING & INTERIOR DECORATION","FINANCIAL & MANAGERIAL ACCOUNTING","FINANCIAL PLANNING IN BUSINESS PLANNING",
                    "FOOD, PACKAGING SCIENCE & TECHNOLOGY","FOREIGN POLICY, DIPLOMACY & INTERNATIONAL RELATIONS","HARDWARE & SOFTWARE TECHNOLOGY",
                    "HORTICULTURE & LANDSCAPING","HOTEL INDUSTRY","HR SPECIALIST","HSE ENGINEERING","HUMAN DIET & NUTRITION","HUMAN RESOURCE",
                    "IMPORT & EXPORT","INDUSTRIAL PSYCHOLOGY","INDUSTRIAL SAFETY MANAGEMENT","INFORMATION TECHNOLOGY","INTERNATIONAL AFFAIRS & THE ROLE OF IGOs",
                    "INTERNATIONAL MARKETING","ISLAMIC BANKING & FINANCE","LIBRARY INFORMATION SCIENCES & NETWORKING","LOGISTIC SUPPLY CHAIN MANAGEMENT",
                    "LOGISTICS, SUPPLY CHAIN MANAGEMENT","MANAGEMENT ACCOUNTING","MARKETING MANAGEMENT","MEDIA & MASS COMMUNICATION","MODERN ACCOUNTANCY",
                    "MONTESSORI TEACHERS TRAINING","MULTINATIONAL FINANCIAL MANAGEMENT","OCCUPATIONAL HEALTH & INDUSTRIAL HYGIENE","OFFICE ADMINISTRATION & MANAGEMENT",
                    "PERFORMANCE MANAGEMENT","PETROLEUM ENGINEERING","PROCUREMENT, STORES & MATERIAL MANAGEMENT","PROFESSIONAL ACCOUNTANCY","PROJECT MANAGEMENT",
                    "PROJECT PLANNING & MANAGEMENT","PSYCHYOLOGY","PUBLIC ADMINISTRATION","PUBLIC HEALTH","PUBLIC HEALTH ADMINISTRATION","QUALITY ASSURANCE & TQM",
                    "RESCUE & DISASTERS MANAGEMENT","ROAD & BRIDGES TECHNOLOGY","SAFETY & SECURITY MANAGEMENT","SALES MANAGEMENT","SCHOOL ADMINISTRATION",
                    "SHIPPING & TRANSPORT MANAGEMENT","SKIN CARE ADVISOR","SOCIAL WORK MANAGEMENT","STRATEGIC INVESTMENT MANAGEMENT","STRATEGIC MARKET MANAGEMENT & BUSINESS POLICY",
                    "STRESS MANAGEMENT","SUPPLY CHAIN MANAGEMENT","TELECOMMUNICATION & NETWORKING","TELECOMMUNICATION & SYSTEM ENGINEERING","TRAVEL AGENCY & TOURISM MANAGEMENT"
                ];
            @endphp
            @foreach($cpmpCourses as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

</section>

<section class="trades-container container my-5">

    <!-- Clinical Medical Programs -->
    <div class="category">
        <h2>Clinical Medical Programs (50)</h2>
        <div class="courses-grid">
            @php
                $clinicalCourses = [
                    "ANESTHESIA TECHNICIAN","CARDIOLOGY","CLINICAL FOOD MICROBIOLOGY","CLINICAL LABORATORY DIAGNOSTICS",
                    "CLINICAL MICROBIOLOGY","CLINICAL NURSING","CLINICAL NUTRITION","CLINICAL PHARMACOLOGY","CLINICAL PSYCHOLOGY",
                    "DENTAL ASSISTANT","DENTAL HYGIENIST","DENTAL TECHNICIAN","DIAGNOSTIC RADIOLOGY","E E G ELECTRO ENCEPHALOGRAPHY",
                    "ECG TECHNICIAN","CNC","ELECTRO ENCEPHALOGRAPHY","EMERGENCY MEDICINE","EPIDEMIOLOGY","FAMILY MEDICINE",
                    "GYNAE HEALTH WORKER (MIDWIFERY)","GYNAECOLOGIST / CHILD SPECIALIST","HEALTH QUALITY ASSURANCE","Health Technology",
                    "Health Technician","MLT","LHV","EPI","INSTRUMENTATION","JUNIOR CLINICAL TECHNICIAN (SURGERY)","LAB TECHNICIAN",
                    "LADY HEALTH VISITOR","LHV TECHNICIAN","MEDICAL ASSISTANT","MEDICAL DEMOGRAPHY","MEDICAL EDUCATION",
                    "MEDICAL LABORATORY TECHNICIAN","MEDICAL TECHNICIAN","NURSING ASSISTANT","NURSING MANAGEMENT",
                    "OCCUPATIONAL MEDICINE","PAIN MANAGEMENT","PATHOLOGY TECHNICIAN","PATIENT CARE TECHNICIAN / DISPENSER",
                    "PHARMACY TECHNICIAN","PHLEBOTOMY","PHYSIOTHERAPY","PHYSIOTHERAPY TECHNICIAN","PRIMARY HEALTH CARE",
                    "PUBLIC HEALTH ENGINEERING","RADIOGRAPHY TECHNICIAN","TELEHEALTH & TELEMEDICINE","ULTRASOUND",
                    "ULTRASOUND DIAGNOSTIC","UROLOGY","X-RAY TECHNICIAN"
                ];
            @endphp
            @foreach($clinicalCourses as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

    <!-- Communication & Languages -->
    <div class="category mt-5">
        <h2>Communication & Languages (16)</h2>
        <div class="courses-grid">
            @php
                $languageCourses = [
                    "Arabic Language","Business & Technical English Writing","Business Communication","Calligraphy",
                    "Chinese Language","Communication","Communication Skills","English Copmprehension","English Language Teaching",
                    "English Language Training","Feature & Column Writing","French Language","Japanese Language","Korean Language",
                    "Malaysian Language","Speech Therapy Programme"
                ];
            @endphp
            @foreach($languageCourses as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

    <!-- Conservation & Environment -->
    <div class="category mt-5">
        <h2>Conservation & Environment (21)</h2>
        <div class="courses-grid">
            @php
                $conservationCourses = [
                    "AGRICULTURE","AGRICULTURE BIOTECHNOLOGY MANAGEMENT","ANIMAL ANATOMY & PHYSIOLOGY","ANIMAL HUSBANDRY",
                    "AQUARIUM & FISHKEEPING","CONSERVATION","CONSERVATION & FORESTRY","ECOLOGY","ENVIRONMENT & POPULATION",
                    "ENVIRONMENTAL LEGISLATION & POLICY","ENVIRONMENTAL MANAGEMENT","ENVIRONMENTAL WASTE MANAGEMENT","HEALTH & FITNESS",
                    "IRRIGATION (AGRICULTURAL)","IRRIGATION MANAGEMENT (HORTICULTURE)","LANDSCAPING","ORGANIC FARMING",
                    "ORGANIC PLANT CULTURE","PLANT PROTECTION","STABLE MANAGEMENT","WILDLIFE MANAGEMENT"
                ];
            @endphp
            @foreach($conservationCourses as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

</section>

<section class="trades-container container my-5">

    <!-- Educational Diplomas -->
    <div class="category">
        <h2>Educational Diplomas (62)</h2>
        <div class="courses-grid">
            @php
                $educationalCourses = [
                    "Advance Teaching Methodologies","Applied Economics","Applied Maths","Arabic Teaching Course",
                    "Art","Art & Design","Art Teaching","Art Teaching Certificate","Art Teaching Diploma",
                    "Arts in Women?s Studies","Business Education","Certificate Teacher (C.T)","Certified Teacher (C.T)",
                    "Coal Technology","College Management","Day Care Center Management","Deaf Education & Hearing Science",
                    "Digital Library Information System","Drawing Master (D.M)","Early Childhood Care & Education",
                    "Early Childhood Education","Education Planning","Education Planning Management","Education Studies",
                    "Educational Marketing & Fundraising","Educational Planning & Management(EPM)",
                    "Educational Planning Management ( EPM )","Educational Psychology","Elementary Education",
                    "Elementary Mathematics","Financial Decision-making in Educational Management","Governance in Education",
                    "Health & Physical Education (Advance)","Health & Physical Education (Junior)","Health & Physical Education (Senior)",
                    "International Montessori Education","Islamic Studies","Islamic Studies","Junior Diploma in Physical Health (J.D.P.E)",
                    "Leadership in Education","Library & Information Sciences","Modern Teaching Techniques","Montessori Education",
                    "Montessori Teachers Training","Office Administration","Office Administration & Management",
                    "Physical Education (Senior)","Population Sciences","Primary Teacher Certificate","Primary Teaching",
                    "Primety Teacher Certificate (PTC)","School Management","School Management","Science Education",
                    "Senior Diploma in Physical Health (S.D.P.E)","Special Education","Special Education","Teacher Training",
                    "Technology Education","Theology Teaching","Theoretical Discipline","University Management","ADE",
                    "Drawing Master","Certificate of Teaching (CT)","Library Science"
                ];
            @endphp
            @foreach($educationalCourses as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

    <!-- Engineering & Technical -->
    <div class="category mt-5">
        <h2>Engineering & Technical (70)</h2>
        <div class="courses-grid">
            @php
                $engineeringTechCourses = [
                    "Aircraft Maintenance Engineering ? Mechanical","Architecture","Architecture Technology","Automation Technology",
                    "Building & Architectural Engineering","Built Environment","Certified Professional Manager in Chemical Engineering",
                    "Chemical Engineering","Chemical Technology","Civil Engineering","Civil Technology","Computational Physics",
                    "Computer Engineering","Computer Information Technology","Computer Science","Computer Technology","Corrosion Engineering",
                    "Electrical Engineering","Electrical Technology","Electronics Engineering","Electronics Technology","Engineering",
                    "Engineering Management","Environmental Engineering","Environmental Sciences","EnvironmentalEngineering",
                    "Food Processing & Preservation Technology","Food Technology","Foundry Technology","Fuel Engineering & Energy Technology",
                    "Geological Engineering","Glass Ceramics & Pottery Development Technology","Health, Safety & Environment Engineer",
                    "High Energy Physics","HSE Inspector (Health, Safety, Environment)","Hydraulics & Irrigation Engineering","Hydrology",
                    "Industrial & Manufacturing Engineering","Industrial Engineering","Instrument Technology","Integrated Building Design",
                    "Leather Technology","Manufacturing Engineering","Mechanical Design Engineering","Mechanical Engineering","Mechanical Technology",
                    "Mechatronics & Control Engineering","Metallurgical Engineering","Metallurgy & Material Engineering",
                    "Microelectronics Engineering & Semiconductor Physics","Mining Engineering","Mountain Conversation & Watershed Management",
                    "Petroleum & Gas Engineering","Petroleum Exploration","Polymer Engineering","Polymer Engineering & Technology",
                    "Power Engineering","Primavera P6 (R-8.3)","Product & Industrial Design","Production Engineering",
                    "Soil Mechanics & Geo-Technical Engineering","Solid State Physics","Space Sciences","Structural Engineering",
                    "Telecommunication Engineering","Thermal Power Engineering","Transportation Engineering","Water Management",
                    "Water Recourses Engineering","Water Sanitnation"
                ];
            @endphp
            @foreach($engineeringTechCourses as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

    <!-- Engineering Diplomas -->
    <div class="category mt-5">
        <h2>Engineering Diplomas (14)</h2>
        <div class="courses-grid">
            @php
                $engineeringDiplomas = [
                    "Auto Engineering","Broad Casting Engineering","Civil Construction","Civil Engineering(Modern Construction)",
                    "Environmental engineering","Petro Chemical Engineering","Power Plant Engineering","Production Engineering",
                    "Project Engineering","Quality Control Engineering","Road Lab Engineering","Sanitary Engineering","Telecom Engineering","Thermal Engineering"
                ];
            @endphp
            @foreach($engineeringDiplomas as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

    <!-- Engineering Programs -->
    <div class="category mt-5">
        <h2>Engineering Programs (121)</h2>
        <div class="courses-grid">
            @php
                $engineeringPrograms = [
                    "ADVANCE ELECTRONICS & CCTV ENGINEERING","ADVANCED CHEMICAL ENGINEERING","ADVANCED CIVIL ENGINEERING","ADVANCED ELECTRICAL TECHNOLOGY",
                    "ADVANCED ELECTRONICS & COMMUNICATION ENGINEERING","ADVANCED INNOVATION MANAGEMENT & NEW PRODUCT DEVELOPMENT","ADVANCED MECHANICAL ENGINEERING",
                    "ADVANCED PETROLEUM REFINERY ENGINEERING","ADVANCED PRODUCTION TECHNOLOGY","ADVANCED THERMAL EMGINEERING","ADVANCED THERMAL ENGINEERING","ASPHALT ENGINEER",
                    "AUTO DIESEL","AUTO DIESEL ENGINEERING","AUTOMOBILE ENGINEERING","BIOCHEMISTRY","BRIDGE ENGINEERING","CERTIFIED QUALITY ENGINEERING PROGRAM",
                    "CHEMICAL ENGINEERING","CIVIL CONSTRUCTION MANAGEMENT","CIVIL ENGINEERING","CIVIL ENGINEERING (ROAD CONSTRUCTION)","CIVIL ENGINEERING CONSTRUCTION",
                    "CIVIL ENGINEERING STRUCTURE","CIVIL ROAD LABORATORY TECHNICIAN","CONTROL SYSTEM ENGINEERING","CONTROL SYSTEMS ENGINEERING","DIESEL PETROL ENGINE",
                    "DIGITAL COMMUNICATIONS","DOCUMENT CONTROLLER (EDRMS)","DOCUMENT CONTROLLER EDRMS (ELECTRONIC DOCUMENT & RECORDS MANAGEMENT SYSTEMS)","EARTH WORK",
                    "ELECTRICAL (INSTALLATION, PLANNING & ESTIMATING)","ELECTRICAL ENGINEERING","ELECTRICAL INSTRUMENTATION ENGINEERING","ELECTRICAL INSTRUMENTS & MEASUREMENTS","ELECTRICAL SUPERVISOR",
                    "ELECTRONIC & RADIO ENGINEERING","ENGINEERING MANAGEMENT","ENVIRONMENT ENGINEERING","ENVIRONMENTAL ENGINEERING","GEOGRAPHIC INFORMATION SYSTEM","GEOLOGY",
                    "H S E ENGINEERING","HARBOUR-DOCK ENGINEERING","HSE MANAGEMENT","HVAC MAINTENACE MANAGER/ ENGINEER","HVAC MECHANICAL","HVACR","INDUSTRIAL DEVELOPMENT, BUDGET & BUDGETARY CONTROL",
                    "INDUSTRIAL ELECTRONICS","INDUSTRIAL ENGINEERING & ORGANIZATION MANAGEMENT","INDUSTRIAL HSE MANAGEMENT","INDUSTRIAL INSTRUMENTATION & CONTROL","INDUSTRIAL MANAGEMENT & HUMAN RELATIONS",
                    "INDUSTRIAL PSYCHOLOGY","INSTRUMENTATION & PROCESS CONTROL","INTERNATIONAL HUMAN RIGHTS","IT SPECIALIST","LAND SURVEYOR","MANAGEMENT INFORMATION & CONTROL SYSTEM",
                    "MATERIAL ENGINEERING","MATERIALS SCIENCE & ENGINEERING","MECHANIC SUPERVISOR","MECHANICAL & ELECTRICAL ENGINEERING (MECHATRONICS)","MECHANICAL ENGINEER (OIL & GAS)","MECHANICAL ENGINEERING",
                    "MECHANICAL ENGINEERING & QUALITY CONTROL","MECHANICAL ENGINEERING (DIESEL, GAS, HEAT ENGINES)","MECHANICAL MEASUREMENTS & INSTRUMENTATION","MECHANICAL, ELECTRICAL, AUTO TECHNOLOGIES","MECHATRONICS","MICROWAVE ENGINEERING",
                    "MINING ENGINEERING","MOBILE COMMUNICATIONS","MOBILE SATELLITE COMMUNICATION","MONITORING & EVALUATING","OIL & GAS EXPLAORATION TECHNIQUES","OIL & GAS EXPLORATION TECHNIQUES",
                    "OIL & GAS TECHNOLOGY","OPTICAL FIBER COMMUNICATION","PETROLEUM ENGINEERING","PHOTOGRAPHER","PLANT MAINTENACE MANAGEMENT","PLANT MAINTENANCE",
                    "POWER PLANT ENGINEERING","PRINCIPLES OF ELECTRICAL ENGINEERING & ELECTRONICS","PROCESS ENGINEERING & MODERN PLANT OPERATIONS","PROCESS ENGINEERING (PLANT OPERATION & WASTE WATER TREATMENT)",
                    "PROCESS ENGINEERING MODERN PLANT OPERATION","PROGRAMMABLE LOGIC CONTROLLERS","QA/QC MECHANICAL","QC/QA INSPECTOR","QUALITY A CRITICAL INTRODUCTION",
                    "QUALITY ASSURANCE (QA)","QUALITY CONTROL (QC)","QUALITY CONTROL ENGINEERING","RADIO TECHNOLOGY","RAILWAY ENGINEERING","REFRIGERATION & AIR CONDITIONING",
                    "RESERVOIR ENGINEERING (OIL WELL PRODUCTION)","RESERVOIR ENGINEERING IN OIL WELL PRODUCTION","ROAD ENGINEERING","SALES ENGINEERING","SANITARY INSPECTOR / OFFICER",
                    "SOFTWARE ENGINEERING","SOLAR ENERGY","SOLAR WIND ENERGY","SYSTEM ANALYST","TELECOMMUNICATION & SYSTEM ENGINEERING","TELECOMMUNICATIONS & DATA RESOURCE MANAGEMENT",
                    "TELECOMMUNICATIONS & NETWORKING","THERMAL ENGINEERING","TUNNEL ENGINEERING","URBAN PLANNING","VETERINARY ASSISTANT","WATER RESOURCES","Water-Quality Trading",
                    "WELDING (X-RAY, G-SIX)","WINDMILL POWER & ENERGY MANAGEMENT","WIRELESS COMMUNICATION SYSTEM & NETWORKS"
                ];
            @endphp
            @foreach($engineeringPrograms as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

</section>

<section class="trades-container container my-5">

    <!-- Executive Diploma -->
    <div class="category">
        <h2>Executive Diploma (26)</h2>
        <div class="courses-grid">
            @php
                $executiveDiploma = [
                    "E-MBA in Logistic & Supply Chain Management","E.MBA in Accounts & Finance","E.MBA in Civil Construction",
                    "E.MBA in Civil Engineering","E.MBA in Construction Management","E.MBA in Geographic Information System(GIS)",
                    "E.MBA in Health Safety Environment(HSE)","E.MBA in Hospital Administration","E.MBA in House Keeping",
                    "E.MBA in Live Stock","E.MBA in Public Health","E.MBA in Safety Engineering","E.MBA in Safety Management",
                    "E.MBA in School Management","Exective Managerment in Insurance","Executive Manager In Business Administration(E.MBA)",
                    "Executive Manager in Environment","Executive Manager in Hotel Industry (EMHI)","Executive Manager in Human Resource (EMHR)",
                    "Executive Manager In Office Administration & Management (EMOA)","Executive Manager in Project Management (EMPM)",
                    "Executive Manager in Project Planning & Management","Executive Manager in Regional Development Studies",
                    "Executive Manager in Strategic Management","Executive Secretary","Health & Beauty Management (DHBM)"
                ];
            @endphp
            @foreach($executiveDiploma as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

    <!-- Fashion & Media -->
    <div class="category mt-5">
        <h2>Fashion & Media (24)</h2>
        <div class="courses-grid">
            @php
                $fashionMedia = [
                    "Art & Design","Arts & Crafts","Digital Media","Drawing Master","Fashion Business","Fashion Designing",
                    "Fashion Marketing","Fashion Media & Communication","Fine Arts","Graphic Arts","Graphic Designing","Interior Design",
                    "Media & Cultural Studies","Media Studies","Multimedia","Multimedia & Graphic Arts","Music","Music Technology",
                    "Painting Master","Performing Arts","Photography","Television Production","Textile Designing","Theatre Arts"
                ];
            @endphp
            @foreach($fashionMedia as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

    <!-- Foreign Policy, Diplomacy, PR & Mass Communications -->
    <div class="category mt-5">
        <h2>Foreign Policy, Diplomacy, Public Relations & Mass Communications (37)</h2>
        <div class="courses-grid">
            @php
                $foreignPolicy = [
                    "ADVERTISING & MEDIA PLANNING","BUSINESS & LABOUR LAW","BUSINESS COMMUNICATION & ORGANIZATION & MANAGEMENT",
                    "BUSINESS COMMUNICATION & REPORT WRITING SKILLS","BUSINESS LETTERS","BUSINESS LETTERS FOR POWERFUL COMMUNICATION",
                    "BUSINESS WRITING","COMMERCIAL CORRESPONDENCE","CONSTITUTIONAL & ADMINISTRATIVE LAW","CONTRAT LAW","CRIME WRITING",
                    "CRIMINAL LAW","DIPLOMACY","EXCELLENCE IN BUSINESS COMMUNICATION","FOREIGN POLICY & DIPLOMACY","FREELANCE JOURNALISM",
                    "IDEAL JOURNALISTIC MANAGEMENT","INTERNATIONAL LAW","INTERNATIONAL RELATIONS","INTERNATIONAL TRADING","JOURNALISM & MEDIA MANAGEMENT",
                    "MASS COMMUNICATION","MASS COMMUNICATION & PUBLIC RELATIONS","MEDIA & MASS COMMUNICATION","MEDIA LITERACY & MASS COMMUNICATION",
                    "PAKISTAN FOREIGN RELATIONS","PHILOSOPHY OF INTERNATIONAL RELATIONS & FOREIGN POLICY","PRINT ELECTRONIC MEDIA","PROOFREADING & EDITING",
                    "PUBLIC RELATIONS","PUBLIC RELATIONS MANAGEMENT","RADIO NEWS REPORTING & PRODUCTION","TECHNICAL REPORT WRITING","THE CONTRACT",
                    "THE INTERNATIONAL BUSINESS LAW","THE POLITICS OF THE COMMON LAW","THE THREAT"
                ];
            @endphp
            @foreach($foreignPolicy as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

    <!-- Health Care Courses -->
    <div class="category mt-5">
        <h2>Health Care Courses (22)</h2>
        <div class="courses-grid">
            @php
                $healthCare = [
                    "ACCIDENT & EMERGENCY CARE","CARDIAC EMERGENCIES","CARDIAC REHABILITATION","CLINICAL COUNSELING","CLINICAL RESEARCH",
                    "EMERGENCY MEDICAL SERVICES","EMERGENCY MEDICINE","FAMILY MEDICINE","FELLOWSHIP IN DIALYSIS","FELLOWSHIP IN INTENSIVE CARE MEDICINE",
                    "HEALTHCARE INFORMATICS","HEALTHCARE OPERATIONS MANAGEMENT","HEALTHCARE QUALITY MANAGEMENT","HOSPITAL ADMINISTRATION",
                    "INFECTION CONTROL","MANAGEMENT OF DIABETES","MANAGEMENT OF ECG","MEDICAL TOURISM","NEUROLOGICAL REHABILITATION",
                    "PHARMACOLOGICAL","RESPIRATORY THERAPY","SPORTS REHABILITATION"
                ];
            @endphp
            @foreach($healthCare as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

    <!-- Hobbies, DIY, Photography -->
    <div class="category mt-5">
        <h2>Hobbies, DIY, Photography (7)</h2>
        <div class="courses-grid">
            @php
                $hobbies = ["CALLIGRAPHY","DIGITAL PHOTOGRAPHY","DRESS MAKING & FASHION DESIGNING","INTERIOR DESIGN",
                "LANDSCAPE PHOTOGRAPHY","METEOROLOGY","PHOTO JOURNALISIM"];
            @endphp
            @foreach($hobbies as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>

    <!-- Hotel & Catering Industry -->
    <div class="category mt-5">
        <h2>Hotel & Catering Industry (23)</h2>
        <div class="courses-grid">
            @php
                $hotelCatering = [
                    "ADVANCED HOSPITALITY & HOTEL MANAGEMENT","ADVANCED HOSPITALITY & HOTEL MGT","BED & BREAKFAT MANAGEMENT","COOKERY COURSE",
                    "FAST FOOD MANAGEMENT","FOOD & BEVERAGES MANAGEMENT","GUEST HOUSE MANAGEMENT","HIGHER ADVANCED HOSPITALITY & HOTEL MANAGEMENT",
                    "HOSPITALITY (COMMERCIAL COOKERY)","HOSPITALITY MANAGEMENT","HOSPITALITY, SALES & MARKETING","HOTEL & MOTEL MANAGEMENT & OPERATIONS",
                    "HOTEL BUSINESS DEVELOPMENT","HOTEL CATERING MANAGEMENT","HOTEL MANAGEMENT","HOTEL MANAGEMENT & TOURISM","HOTEL MANAGEMENT, MARKETING & HUMAN RESOURCES",
                    "RECREATION & LEISURE MANAGEMENT","RESTAURANT MANAGEMENT","SNACK BAR & CAFE MANAGEMENT","TOURISM MANAGEMENT","TRAVEL TOURISM & HOSPITALITY MANAGEMENT",
                    "WAITERING MANAGEMET"
                ];
            @endphp
            @foreach($hotelCatering as $course)
                <div class="course-card">{{ $course }}</div>
            @endforeach
        </div>
    </div>
    <div class="category mt-5">
    <h2>Journalism & Public Relation (3)</h2>
    <div class="courses-grid">
        @php
            $journalismCourses = [
                "INTERNATIONAL INTERVIEWING & COUNSELING",
                "JOURNALISM & PUBLIC RELATION",
                "MEDIA STUDIES"
            ];
        @endphp
        @foreach($journalismCourses as $course)
            <div class="course-card">{{ $course }}</div>
        @endforeach
    </div>
</div>

{{-- Law Courses --}}
<div class="category mt-5">
    <h2>Law Courses (46)</h2>
    <div class="courses-grid">
        @php
            $lawCourses = [
                "Banking Finance Law","Banking Laws","Business & Labor Laws","Child Labor Law",
                "Commercial & Corporate Law","Commercial & Corporate Law","Common Law",
                "Comparative & Foreign Law","Comparative & International Dispute Resolution",
                "Competition Law","Computer & Communication Law","Corporate & Securities Law",
                "Criminology","Criminology & Criminal Justice","Economic Regulation",
                "Economic Regulations","Environmental & Natural Resources Law","Environmental Law",
                "Equality & Trust","European Law","Family Law","Human Rights Law",
                "Immigration & Nationality Law","Income & Sages Tax Law","Insurance Law",
                "Intellectual Property & Banking Law","Intellectual Property Law","International Business Law",
                "International Dispute Resolution","International Immigration Law","International Trade Law",
                "Labour Law","Law & Development","Legal Theory & History","Maritime Law",
                "Marriage, Family & Family Laws","Media Law","Mercantile Law","Procedural Law",
                "Public International Law","Public Law","Sales & Income Tax law","Tax Law",
                "Taxation Law","Trade Mark Law & Practice","Women rights"
            ];
        @endphp
        @foreach($lawCourses as $course)
            <div class="course-card">{{ $course }}</div>
        @endforeach
    </div>
</div>

{{-- Management Courses --}}
<div class="category mt-5">
    <h2>Management Courses (48)</h2>
    <div class="courses-grid">
        @php
            $managementCourses = [
                "Business Administration","Business Communication","Business Economics","Communication Skills",
                "Communication Studies","Communication Studies(Development Journalisms)","Communication Studies(Professional Track)",
                "Criminology & Security Studies","Criminology & Security Studies (Self-Supporting)","Development Support Communication",
                "Diplomacy & Strategies Studies","Entrepreneurship Development","Human Resource & Personal Management",
                "Human Resource Development","Human Resource Practitioner","Humanities","Humanities & Social Sciences",
                "Humanities & Social Sciences","Information & Operational Management","International Affairs","International Relations",
                "Local Government","Management","Management Principles","Managing Human Resources","Mass Communication",
                "PGD – Human Resource Management","Philosophy","Political Science","Professionalism in HRM",
                "Project Implementation Management","Project Management","Project Management Information System",
                "Project Management Professional","Project Planning & Control","Project Planning & Control Management",
                "Project Planning & Management","Project Resource Management","Public Administration",
                "Quality & Performance Management","Quality Management","Social & Cultural Studies","Social Sciences",
                "Social Work","Sociology","Sociology & Sociocultural Studies","Sport Science","Total Quality Management"
            ];
        @endphp
        @foreach($managementCourses as $course)
            <div class="course-card">{{ $course }}</div>
        @endforeach
    </div>
<div class="category mt-5">
    <h2>MANAGERIAL EXECUTIVE DIPLOMA PROGRAMS (12)</h2>
    <div class="courses-grid">
        @php
            $executiveDiplomaCourses = [
                "EXECUTIVE MANAGER IN BUSINESS ADMINISTRATION",
                "EXECUTIVE MANAGER IN ENVIRONMENTAL MANAGEMENT",
                "EXECUTIVE MANAGER IN HOTEL INDUSTRY",
                "EXECUTIVE MANAGER IN HUMAN RESOURCE",
                "EXECUTIVE MANAGER IN OFFICE ADMINISTRATION & MANAGEMENT",
                "EXECUTIVE MANAGER IN PROJECT MANAGEMENT",
                "EXECUTIVE MANAGER IN PROJECT PLANNING & MANAGEMENT",
                "EXECUTIVE MANAGER IN REGIONAL DEVELOPMENT STUDIES",
                "EXECUTIVE MANAGER IN STRATEGIC MANAGEMENT",
                "EXECUTIVE SECRETARY",
                "HEALTH & BEAUTY MANAGEMENT",
                "WOMEN’S HEALTH PRACTITIONER"
            ];
        @endphp
        @foreach($executiveDiplomaCourses as $course)
            <div class="course-card">{{ $course }}</div>
        @endforeach
    </div>
</div>

{{-- Marketing Courses --}}
<div class="category mt-5">
    <h2>Marketing Courses (19)</h2>
    <div class="courses-grid">
        @php
            $marketingCourses = [
                "Advertising, Sales Promotion & Public Relations",
                "Business Administration with Major in Marketing",
                "Business Logistics & Supply Chain Management",
                "Competitive Marketing Strategy",
                "Customer Relationship Management",
                "International Marketing",
                "Internet Marketing Management",
                "Logistics Marketing Management",
                "Marketing Management",
                "Marketing Research",
                "Marketing Strategies",
                "Modern Marketing Technologies",
                "Research Methods",
                "Sale Management",
                "Sales & Marketing",
                "Sales, Distribution Management & Market Research",
                "Sales, Marketing & Distribution Management",
                "Salesmanship",
                "Specialization in Marketing"
            ];
        @endphp
        @foreach($marketingCourses as $course)
            <div class="course-card">{{ $course }}</div>
        @endforeach
    </div>
</div>

{{-- Marketing Management Courses --}}
<div class="category mt-5">
    <h2>Marketing Management (42)</h2>
    <div class="courses-grid">
        @php
            $marketingManagementCourses = [
                "ADVANCED MACROECONOMICS",
                "ADVANCED MARKETING & SALES MANAGEMENT",
                "ADVERTISING, SALES PROMOTION & PUBLIC RELATIONS",
                "BANKING & FINANCE",
                "BASIC MARKETING",
                "BUSINESS ADMINISTRATION IN MARKETING",
                "BUSINESS ADMINISTRATION WITH MAJOR IN MARKETING",
                "BUSINESS INFORMATION SYSTEM & MARKETING",
                "BUSINESS MARKET MANAGEMENT",
                "COMPETITIVE MARKETING STRATEGY",
                "CUSTOMER RELATIONSHIP MANAGEMENT",
                "CUSTOMER RELATIONSHIP MANAGEMENT & E-MARKETING STRATEGIES",
                "E-BUSINESS & CRM APPLICATIONS",
                "EXECUTIVE MANAGER IN HOTEL INDUSTRY",
                "GLOBAL MARKETING",
                "HOSPITALITY, SALES & MARKETING",
                "INCOME TAX LAWS MANAGEMENT",
                "INTERNATIONAL MARKETING",
                "INTERNATIONAL TRADING & BONDED WAREHOUSING",
                "INTERNET MARKETING MANAGEMENT",
                "LOGESTICS MARKETING MANAGEMENT",
                "MANAGERIAL ECONOMICS",
                "MANAGING MARKETS & SUSTAIN ABILITY MANAGEMENT",
                "MARKETING",
                "MARKETING & FINANCE MANAGEMENT",
                "MARKETING DISTRIBUTION MANAGEMENT FOR HOSPITALITY & TOURISM",
                "MARKETING MANAGEMENT",
                "MARKETING SALES & DISTRIBUTION MGT",
                "MARKETING TARGET MANAGEMENT",
                "MARKETING, SALES & DISTRIBUTION MANAGEMENT",
                "MICRO/MACRO MARKETING",
                "MODERN MARKETING TECHNOLOGIES",
                "ORGANIZATIONAL BEHAVIOR",
                "PRINCIPLES OF MARKETING",
                "SALES & MARKETING",
                "SALES MANAGEMENT",
                "SOCIOLOGY MANAGEMENT",
                "STRATEGIC MANAGEMENT & BUSINESS POLICY",
                "SYSTEMATIC INVESTMENT MANAGEMENT",
                "THE E-BUSINESS REVOLUTION",
                "THE MANAGEMENT & CONTROL OF QUALITY",
                "THE MARKETING ENVIRONMENT"
            ];
        @endphp
        @foreach($marketingManagementCourses as $course)
            <div class="course-card">{{ $course }}</div>
        @endforeach
    </div>
</div>

{{-- Medical Courses --}}
<div class="category mt-5">
    <h2>Medical Courses (90)</h2>
    <div class="courses-grid">
        @php
            $medicalCourses = [
                "Abnormal Psychology","Applied Physics","Applied Psychology","Botany",
                "Clinical Laboratory Diagnostics","Clinical Laboratory Sciences","Clinical Nutrition","Clinical Psychology",
                "Cognitive Psychology","Communication Ophthalmology","Community Health Management","Consumer Psychology",
                "Counseling","Dental Hygiene","Dental Sciences","Dental Surgery","Dental Technician","Diagnostics Radiology",
                "Dietetics & Nutrition","ECG Technician","Emergency Health Sciences","Emergency Medical Technician","Fitness & Nutrition",
                "Food Science & Technology","Forensic Psychology","Gender Issues in Psychology","Health & Human Sciences","Health Administration",
                "Health Care Administration","Health Education","Health History","Health Psychology","History & Systems of Psychology",
                "Hospital Administration & HRM","Human Diet & Nutrition","Inorganic Chemistry","International Dentist Education",
                "Medical Administrative","Medical Assistant","Medical Education","Medical Laboratory Assistant","Medical Laboratory Technician",
                "Medical Office Administration","Medical Office Assistant","Medical Office Management","Medical Office Specialist",
                "Medical Receptionist","Medical Sciences","Medical Terminology","Medical Transcriptionist","Medicine & Medical Biosciences",
                "Microbiology & Molecular Genetics","Midwifery","Molecular Biology","Mycology & Plant Pathology","Nursing","Nursing Assistant",
                "Nursing Assistant (Male / Female)","Nutrition","Occupational Therapy","Organizational Psychology","Pain Management",
                "Paramedic Studies","Patient Care Dispenser / Technician","Personality Psychology","Pharmaceutical Chemistry","Pharmaceutics",
                "Pharmacognosy","Pharmacology","Pharmacy","Pharmacy & Bio-Medical Sciences","Pharmacy Technician","Philosophy",
                "Philosophy in Nursing","Physical Therapy","Physician Assistant Studies","Physics with Computer Science","Physiotherapy",
                "Positive Psychology","Psychology","Public Health","Public Health Administration","Public Health Nutrition Management",
                "Radiography","Science","Social Psychology","Sports Medicine","Stress Psychology","Ultrasound Diagnosis","X-Ray Technician"
            ];
        @endphp
        @foreach($medicalCourses as $course)
            <div class="course-card">{{ $course }}</div>
        @endforeach
    </div>
</div>

{{-- Medical Diplomas --}}
<div class="category mt-5">
    <h2>Medical Diplomas (76)</h2>
    <div class="courses-grid">
        @php
            $medicalDiplomas = [
                "Administrative law","Alternative Medicine","Anaesthesia Assistant","Auco Puncture","Business law",
                "Cardiac Catherization","Central Stirilization Services Technology","Central supply department Technician",
                "Civil law","Clinical Assistant","Clinical Psychology","Community Health","Congnitive Psychology",
                "Consumer Psychology","Corporate law","Dental Hygeinist","Dental Technician","Diabetes",
                "Diagnostic Ultrasound","Disaster Management","Dispenser","Doppler Ultrasound","E.C.G","ENT",
                "Exercise & Fitness training","Exercise Physiology","Exercise Theraphy","Fetal Medicine Ultrasound",
                "Forensic Psychology","General Issues In Psychology","Health Psychology","Hijama (Alternative)",
                "History & Systems of Psychology","Homoepathy","Hospital Administration & HRM","Hospital Management",
                "Human Anatomy","Human Diet & Nutrition","Human Optometry","industrial law","Industrial Psychology",
                "Kidney Dialysis","Laboratory Technician","Livestock Management & Food","Medical Education",
                "Medical First Aid Technician","Medical Record Technician","Medical Technician","Medical Terminologies",
                "Minor Surgery","Nursing Assistant ( Male/Female )","Nursing Management","Ophthalmic Technicain",
                "Opthalmology","Ortho paedic care & surgery","Orthopaedics","OT Management","Paedriatics",
                "Pain Management","Pathalogy","Personality Psycology","Pharmacy Technician","Phlebotomy",
                "Positive Psychology","Psychology","Public Health","Public Health Administration","Skin Care",
                "Sport Psychology","Sports Health","Stress Management","Surgical Technician (OT)","Unitology",
                "Ward Administration","Ward Assistant","X-Rays Technician"
            ];
        @endphp
        @foreach($medicalDiplomas as $course)
            <div class="course-card">{{ $course }}</div>
        @endforeach
    </div>
</div>

{{-- Misc Courses --}}
<div class="category mt-5">
    <h2>Misc COURSES (169)</h2>
    <div class="courses-grid">
        @php
            $miscCourses = [
                "Accounts Management","Advanced Comuter Architecture","ADVANCED CUSTOMER RELATIONSHIP MANAGEMENT & E-MARKETING STRATEGIES",
                "Advanced Financial Accounting","ADVANCED OFFICE ADMINISTRATION","ADVANCED PRODUCTION MANAGEMENT","ADVANCED STRATEGIC MANAGEMENT",
                "ADVERTISING & MEDIA PLANNING MANAGEMENT","Advertizing & Promotion","Algorithms","Art & Craft","Artificial Intelligence","Auditing",
                "Aviation & Airport Security","Brand Management","Business","Business & Finance Management","Business & Labour Law","Business Accounting & Finance",
                "Business Administration & Management","Business Ethics","Business Finance","BUSINESS INFORMATION SYSTEM (BUS) & MARKETING",
                "Business Mathematics & Statistics","Business Planning","Calculus & Analytical Geometry","Cell Phone Forensic","Change Management",
                "College & University Management","Commercial & Corporate Law","Compiler Construction","Computer Archetecture","Computer Graphics",
                "Computer Networks","Computerized Accounting System","Conflict Management","Corporate Finance","Cost & Management Accounting",
                "Cultural Anthropology","Cyber Crime","Data Communications","Data Resource Management","Data Structure","Data Warehousing",
                "Database Management System","Differential Equations","Digital Logic Design","Diploma House Keeping","Discrete Mathematic","E-Commerce",
                "E-Marketing Strategies","Early Childhood Care & Education","Enterpreneurship","Enterpreneurship","ENTREPRENEURSHIP MANAGEMENT",
                "Environmental Ideology & Its Sustainability","Executive Time Management","False Ceiling & Decoration","Financial Accounting",
                "Financial Institution Management","Financial Management","Financial Statement Analysis","Flood Risk Management","Forrestory Management",
                "Geology Engineering","Globalization of Media","Hospital Administration & HRM","Hospital Stores Management",
                "HOSPITAL STORES, PROCUREMENT & MATERIAL MANAGEMENT","HOSPITALITY SALES & MARKETING","Hotel (Cook)","Housekeeping Manager",
                "Human Relations","Human Resource Development","Human Resource Information System","Human Resource Management ( HRM )",
                "Human Rrsource Management ( HRM )","IDEAL JOURNALISTIC MANAGEMENT","In Drawing Master","INCOME TAX LAWS MANAGEMENT",
                "Industrial Engineering","Insurance Management","Intellectual Property Rights","International Business Management","International Marketing",
                "International Relations ( IR )","INVENTORY CONTROL & MANAGEMENT","Investment Analysis & Portfolio Manag","Islamic Banking","Journalistic Writing",
                "Knowledge Management","Landscaping","Leadership & Motivation","Leadership & Team Management","LEADERSHIP IN PROJECT MANAGEMENT","Library Management",
                "Linear Algebra","Livestock Management & Dairy Products","Macro economics","Management","Management of Financial Institution","Marketing",
                "Marketing Management","MARKETING, HUMAN RESOURCES & LEADERSHIP MOTIVATION","Mass Communication","Media Management","Microeconomics","Midwifry",
                "Modern Construction Management","Modern Inventory Control & Management","Modern Security Communication","Modern Social Work Management",
                "Money & Banking","Monitoring & Evaluation","News Cameraman","NGO Management","Numerical Analysis","Nursery Management","Object Oriented Programming",
                "Office Administration","Operating System","Operations Research","Optical Fiber Communication","Organization Development","Organization Management",
                "Organizational Behaviour","Pakistan Studies","Physics","Plant Maintenance Management","Policy Analysis","Practical Auditing",
                "Process Engineering & Plant Operation","Procurement Stores & Materials Manage","Procurement Stores & Materials Management","PRODUCTION MANAGEMENT",
                "Production/Operation Management","Productions & Operations Management","Programming","Project Management","Project Management Professional",
                "Pshychotherapy","Public Administration","Public Health","Public Health Administration","Quality Control Management","Radio News Reporting & Production",
                "Research Methods","Safety Fire Management","Sale & Marketing","Sales Management","SME Management","Social Mobilizer","Sociology","Software Project Management",
                "Statistics & Probability","Strategic Management","System Programming","Takaful ( Islamic Insurrance )","Technical Report Writing","Tele Communication",
                "Texation Management","THE CALL CENTER MANAGEMENT","The WTO & the Multilateral Trading System","TOTAL QUALITY CONTROL","Total Quality Management",
                "Transport Management","TV News Reporting & Production","Visual Programming","Web Design & Development"
            ];
        @endphp
        @foreach($miscCourses as $course)
            <div class="course-card">{{ $course }}</div>
        @endforeach
    </div>
</div>

{{-- Networking & Programming --}}
<div class="category mt-5">
    <h2>Networking & Programming (4)</h2>
    <div class="courses-grid">
        @php
            $networkingCourses = [
                "COMPUTER NETWORKING","COMPUTER PROGRAMMER","COMPUTER PROGRAMMING","INFORMATION SECURITY & IT"
            ];
        @endphp
        @foreach($networkingCourses as $course)
            <div class="course-card">{{ $course }}</div>
        @endforeach
    </div>
</div>

{{-- Paramedical Technologies --}}
<div class="category mt-5">
    <h2>Paramedical Technologies (46)</h2>
    <div class="courses-grid">
        @php
            $paramedical = [
                "Abnormal Psychology","Anaesthesia Assistant","Anaesthesia Technician","Cardiology","Child Health",
                "Clinical Assistant","Clinical Psychology","Congnitive Psychology","Consumer Psychology","CT Scan/MRI",
                "Dental Technician","Diagnostic Ultrasound","Disaster Management","Dispensor Assistant","Family Medicine",
                "General Issues In Psychology","Gynae","Herbal Medicine/Treatment by food","Hijama (Alternative)","Hospital Management",
                "Human Diet & Nutrition","Human Optometry","Laboratory Technician","Livestock Management & Food","Medical Education",
                "Medical Technician","Mid-Wifery","Nursing Assistant ( Male/Female )","Nursing Management","Occupational Health",
                "Optician","Orthopedic Technician","OT Assistant","OT Management","paediatric cardiology","Pain Management",
                "Pathalogy","Pharmacy Technician","Physiotheraphy","Social Psychology","Stress Management","Surgical Technician (OT)",
                "Tib E Nabavi","Veterinary asstt","Ward Administration","X-Rays Technician"
            ];
        @endphp
        @foreach($paramedical as $course)
            <div class="course-card">{{ $course }}</div>
        @endforeach
    </div>
</div>

{{-- Preventive Medical Programs --}}
<div class="category mt-5">
    <h2>Preventive Medical Programs (75)</h2>
    <div class="courses-grid">
        @php
            $preventive = [
                "ABNORMAL PSYCHOLOGY","ADVANCED DIPLOMA OF HUMAN BIOLOGY","BUSINESS INTELLIGENCE","CAREERS COUNSELING",
                "CHILD HEALTH","CHILD PHYSCHOLOGY","CHILD PSYCHOLOGY","CHILDREN’S NUTRITION","CLINICAL FOOD MICROBIOLOGY",
                "CLINICAL PHYSIOLOGY","COGNITIVE PSYCHOLOGY","COMMUNITY CHILD DEVELOPMENT","COMMUNITY DEVELOPMENT",
                "COMMUNITY HEALTH MANAGEMENT","DIET & NUTRITION ADVISOR","EARLY CHILDHOOD CARE & EDUCATION",
                "ELECTRO HOMEO PATHY MEDICINE","ELECTRO HOMEOPATHY","ENT TECHNICIAN","ENVIRONMENT & POPULATION","EPIDEMIOLOGY",
                "FAMILY PLANNING","FAMILY PLANNING EDUCATION","FITNESS MANAGEMENT","FOOD & BEVERAGE MANAGEMENT",
                "FOOD PACKAGING, SCIENCE & TECHNOLOGY","FORENSIC PSYCHOLOGY","FORENSIC STUDIES","GASTROENTEROLOGY",
                "GENERAL PHYCHOLOGY","HEALTH & FITNESS","HEALTH & SOCIAL CARE","HEALTH CARE ADMINISTRATION (Medical Technology)",
                "HEALTH CARE MANAGEMENT","HEALTH CARE TECHNOLOGY","HEALTH MANAGEMENT","HEALTH PSYCHOLOGY","HEALTH SCIENCES",
                "HERBALISM","HISTORY & SYSTEMS OF PSYCHOLOGY","HIV/AIDS & HEPATITIS","HOSPITAL & HEALTH CARE ADMINISTRATION",
                "HOSPITAL ADMINISTRATION & HRM","HOSPITAL MANAGEMENT","HOSPITAL WARD ADMINISTRATION","HUMAN ANATOMY",
                "HUMAN DIET & NUTRITION","INFRASTRUCTURE FOR COMMUNITY DEVELOPMENT","ISLAMIC METHOD OF SHIFA","ISLAMIC METHODS OF SHIFA",
                "MATERNAL HEALTH CARE","MEDICAL DEMOGRAPHY","MEDICAL EMERGENCY & FIRST AID","MEDICAL TERMINOLOGY","MEDICINAL HERBS",
                "ORGANIZATIONAL PSYCHOLOGY","PHYSICAL MEDICINE & REHABILITATION","PHYSICAL THERAPY","POSITIVE PSYCHOLOGY",
                "Preventive Medical Programs","PRIMARY HEALTH CARE","PUBLIC HEALTH","PUBLIC HEALTH ADMINISTRATION",
                "PUBLIC HEALTH MANAGEMENT","PUBLIC HEALTH NUTRITION MANAGEMENT","PYSCHOLOGY","REPRODUCTIVE HEALTH SERVICE PACKAGE",
                "RISK ASSURANCE MANAGEMENT & FINANCIAL SERVICES","SANITARY INSPECTOR","SOCIAL PSYCHOLOGY","TIBBI DISPENSER",
                "VETERINARY MANAGEMENT / ASSISTANT","WELGING (G-SIX)","WOMEN & GENDER STUDIES","WOMEN’S HEALTH PRACTITIONER"
            ];
        @endphp
        @foreach($preventive as $course)
            <div class="course-card">{{ $course }}</div>
        @endforeach
    </div>
</div>

{{-- Professional Courses --}}
<div class="category mt-5">
    <h2>Professional Courses (24)</h2>
    <div class="courses-grid">
        @php
            $professional = [
                "Auto Electrician","Auto Mechanic","Civil Drafting","Civil Surveying","Construction & the Built Environment",
                "Environmental & Land-based Studies","Geography","Health Safety & Environment","Heating, Ventilation & Air-Conditioning (HVAC)",
                "Illustration","Insurance & Risk Management","Linguistics","Manufacturing & Product Design","Natural & Construction Materials",
                "Plant Breeding, Genetics & Molecular Biology","Plumbing a Sanitary Fitting","Practical Discipline","Product & Industrial Design",
                "Quantity Surveyor","Shoe Designing & Modeling","Soil & Environmental Sciences","Textile Engineering & Technology",
                "Textile Processing Technology","Youth & Community Work"
            ];
        @endphp
        @foreach($professional as $course)
            <div class="course-card">{{ $course }}</div>
        @endforeach
    </div>
</div>


</section>

<style>
/* Header */
.trades-header {
    background-color: #007F3F;
    color: #fff;
}
.trades-header h1 { font-size: 2.5rem; margin-bottom: 10px; }
.trades-header p { font-size: 1.1rem; }

/* Courses Grid */
.courses-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    margin-top: 20px;
}

.course-card {
    background-color: #fff;
    padding: 15px;
    border-radius: 10px;
    text-align: center;
    font-weight: 500;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    word-wrap: break-word;
}

.course-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.15);
}

/* Category Heading */
.category h2 {
    color: #007F3F;
    margin-bottom: 15px;
    font-size: 1.6rem;
}

/* Mobile Responsive */
@media(max-width:768px){
    .trades-header h1 { font-size: 2rem; }
    .trades-header p { font-size: 1rem; }
    .course-card { padding: 12px; font-size: 0.9rem; }
    .category h2 { font-size: 1.4rem; }
}
</style>

@endsection
