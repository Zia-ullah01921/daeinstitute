@extends('layouts.app')
@section('constant')
 <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
       <section class="page-header">
       <h1>Our Partner Institutes</h1>
       <p>BTTE collaborates with these institutes for quality education and training</p>
   </section>

   <section class="card-container">
       <!-- Partner Cards -->
       <div class="partner-card hidden-card" >
           <h5>Modern Institute of IT & Vocational</h5>
           <p>Aurangzeb House, Link Road, Abbottabad</p>
       </div>

       <div class="partner-card hidden-card">
           <h5>Abdullah Institute of Technology (AIT)</h5>
           <p>Near Alam Academy, Main Mansehra Road, Abbottabad</p>
       </div>

       <div class="partner-card hidden-card" >
           <h5>Mashal Technical Education System</h5>
           <p>Jinah Abad, Abbottabad</p>
       </div>

       <div class="partner-card hidden-card" >
           <h5>Professional Institute of Modern Studies (PIMS)</h5>
           <p>Yousaf Plaza, Main Mansehra Road, Abbottabad</p>
       </div>

       <div class="partner-card hidden-card" >
           <h5>Professional Institute of Computer Training (PICT)</h5>
           <p>Yousaf Plaza, Main Mansehra Road, Abbottabad</p>
       </div>

       <div class="partner-card hidden-card" >
           <h5>Modern Institute of Science & Technology</h5>
           <p>Narrian Road, Abbottabad</p>
       </div>
       <!-- Additional Partner Cards -->
       <div class="partner-card hidden-card " >
           <h5>World Wide Institute of Information Technology</h5>
           <p>  </p>
       </div>

       <div class="partner-card hidden-card">
           <h5>Asia Institute of Medical Sciences</h5>
           <p>Main Chowk, Mardan</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Dubai Institute of Information Technology</h5>
           <p>Shah G Market, Oghi</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Naeem Institute of IT & Vocational</h5>
           <p>Al-Quresh Market, Oghi</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Danbasco Music Academy Abbottabad</h5>
           <p>Street # 12, Bilal Town, Abbottabad</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Sky Institute of Computer Sciences</h5>
           <p>College Doraha, Mansehra</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Oregon Educational Institute</h5>
           <p>Nawansher, Abbottabad</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Fatima Technical & Vocational Training Institute</h5>
           <p>Havelian, Abbottabad</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Jinah Institute of Information Technology</h5>
           <p>Havelian, Abbottabad</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>NICE Institute of Technology</h5>
           <p>Liaqat Market, Hospital Road, Swabi</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Sarhad Institute of Information Technology</h5>
           <p>Zaida, Swabi</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Nandihar Institute of Science & Technology Battagram</h5>
           <p>Pamil Ada, Battagram</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Modern Institute of Science & Technology</h5>
           <p>Baghrian Chowk Near HBL, Lahore</p>
       </div>

       <!-- Next batch of Partner Cards -->
       <div class="partner-card hidden-card" style="display:none;">
           <h5>PACE Institute of IT & Technology, Battagram</h5>
           <p>Opp: TMA Office, Ajmera Road, Battagram</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Punjab Institute of Professional Studiess (PIPS) Lahore</h5>
           <p>Gulbarag 2, Lahore</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Modern Institute of Science & Technology</h5>
           <p>Bara Kahu, Islamabad</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Globel Institute of Technical & Professional Education</h5>
           <p>Main Road, Gari Habib Ullah, Balakot</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Envision Institute of Professional Studies</h5>
           <p>Sargodha Road, Talagang, Chakwal</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Abaseen Training Center</h5>
           <p>Near Pamil Adda, Battagram</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Modern Institute of Science & Technology</h5>
           <p>Nazim Abad # 2, Karachi</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>The Last Artist Motivational Institute</h5>
           <p>2nd Floor Kareem Plaza Main D stop Haripur</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Virsa Institute Of Professional Training & Languages</h5>
           <p>Opp to Girls Pilot School Main Circular Road Haripur</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Al Qadir Institute Of Modern Technology</h5>
           <p>Near Rehmania Road Girls Post Graduate College Nishaat School Moh khu Haripur</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Tech Village Institute of Information Technology</h5>
           <p>1st Floor, Ashraf Khan Plaza, Near, Kala Khan Tikka Shop, Link Road, Abbottabad</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Advanced Technology College (Mansehra Campus)</h5>
           <p>3rd Floor, Al-Syed Plaza, Shinkiari Road, Mansehra</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Advanced Technology College (Abbottabad Campus)</h5>
           <p>Maskeen Plaza Chandni Chowk Supply Bazaar Abbottabad</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Layyah Institute of Technology</h5>
           <p>Layyah Road, Chowk Azam, Layyah</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Malakand Institute of Medical Sciences</h5>
           <p>Dargai, Malakand</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Mashal Technical Education System</h5>
           <p>Mansehra</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Mansehra Polytechnic Institute & College Of Commerce</h5>
           <p>College Dohara, Mansehra</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Quaid Computer & Technical Education Institute</h5>
           <p>Gohadpur, Sialkot</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Mega Technical & Vocational College</h5>
           <p>Abu Bakar Plaza, Depo Road, Havelian</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Glorious College of Science & Technology</h5>
           <p>Swabi</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>The Grace College of Technology & Computer Sciences Lahore</h5>
           <p>New Jail Road, Chungi Amer Sidhu, Lahore</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Washi's Beauty Poular & Training Center</h5>
           <p>Near Pak Oman Bank, Safdar Road, Mansehra</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Institute of Science & Technology International Karachi</h5>
           <p>C-138 Extenssion, Gulshan-e-Hadeed, Phase 2, Near Al-Khidmat Hospital, Bin Qasim Town, Malir, Karachi</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Al Jannat Institute of Trade & Technical Education</h5>
           <p>New City 2, Islamabad</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Vision Technical Institute</h5>
           <p>Chock Shah Abbass Islam Nager Street#5, Multan</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>The Success Institute of IT & Technology</h5>
           <p>Naeem Ahmad Jan Shaheed Road Sillanwali, Sargodha</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Allama Iqbal Technical Education Center</h5>
           <p>Chowk Kotli Behram, Gohad Pur Road, Sialkot</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Modern Institute of Science & Technology</h5>
           <p>Ludday Wala Warrraich, Gujranwala</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Modern Institute of Science & Technology</h5>
           <p>Bashir Colony, Street#:1, Near Akhuwat Office, Sargodha</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Allai Institute of Science & Technology</h5>
           <p>Main Bazar Banna Chowk, Allai, Battagram</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>College of Computer Sciences</h5>
           <p>Azeez Street House # 1321/MC Mohala Daras Basirpur</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Lead Institute of Medical & Professional Sciences</h5>
           <p>Piplan, Mianwali</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Future Vocational & Technical College</h5>
           <p>Near Bank Alfah, Chungi No:6, Multan</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>National College of Technology</h5>
           <p>University Road, The Mall of Sargodha</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Lincoln College</h5>
           <p>Farooq Colony Satellite Town, Sargodha</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Future Vocational & Technical College</h5>
           <p>Chungi No:6 Near Bank Alfah, Multan</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Hadi Computer Center</h5>
           <p>Girote, Khushab</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>GOLDEN PEAK INSTITUTE OF COMPUTER SCIENCES</h5>
           <p>JHELUM ROAD, OPPOSITE SUBHAN ELECTRONICS, 1ST FLOOR ALI KIDS CORNER, PIND DADAN KHAN, JHELUM</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>City College of Technology & Modern Languages</h5>
           <p>Mardan Road, Swabi</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Islamabad Vocational & Technical Institute Islamabad</h5>
           <p>London Plaza, G-9 Markas, Islamabad</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>MUSLIM INSTITUTE OF COMPUTER SCIENCES</h5>
           <p>CHANDRAY ROAD CHUNGI AMER SIDHU LAHORE</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>FIT Computer Institute</h5>
           <p>Dunyapur Road Dokota Mailsi, District Vehari</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>STAR INSTITUTE OF TECHNOLOGY</h5>
           <p>Bhera Malakwal Road Miani, Sargodha</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Islamia College of Management Sciences</h5>
           <p>Madni Chowk, Pindi Road, Talagang, Chakwal</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>VSA (Pvt) Limited</h5>
           <p>Office No 5, 1st Floor, Khyber Plaza, G-15 Markaz, Islamabad</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>The Sun Shine College</h5>
           <p>Quaidabad, Khushab</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>ALMUSLIM COMPUTER INSTITUTE</h5>
           <p>People Colony, MUSLIM School Road, Multan</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Universal Academy</h5>
           <p>Near Ghosia Masjid, Karimpura, Abbottabad</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>TECHDOT INSTITUTE</h5>
           <p>Near National Bank, Upper Birote, Abbottabad</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>THE MAX ACADEMY</h5>
           <p>H#: 17, St#: 02, Nasrat Nagar, Near Naya Nazimabad, Karachi</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>DS Computer Academy</h5>
           <p>Main Bain Bazar, Dhanna, Tehsil Khuriata, District Kotli (AJK)</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Angels College of Nursing & Allied Health Sciences</h5>
           <p>Saidu Sharif, Swat</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>NEW UK LINES Language College</h5>
           <p>Lala Zar Road, Bhalwal, District Sargodha</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>NEW UK LINES Language College</h5>
           <p>Superior Housing Society, Opp. Bahria Town, Lahore</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Wisdom Educational Institution</h5>
           <p>Chak no 46-3R, Haroonabad, District Bahawalnagar</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Ali Hospital & Paramedical College</h5>
           <p>70B Main Road, Sitara Colony, Faisalabad</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Dawood Institute of Medical Sciences</h5>
           <p>Bypass Road, Khwaja Town, Mardan, KPK</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>PREMIER Language College</h5>
           <p>Spring Tide School, Jalwala Road, Bahawalnagar</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Interactive Education Network (Pvt) Limited</h5>
           <p>First Floor, Milhan Heights, D-148 Block D, Satellite Town, Rawalpindi</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Sultan Institute of Science and Technology</h5>
           <p>S/M/L/ST/QA/SL/GH kB 74200, Malir, Karachi</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>G.M Education Center & College System</h5>
           <p>Front of Ravian High School, Muhammadabad, Abdul Hakeem Road, Sandhilianwali</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Fahad Computer Training Center</h5>
           <p>Al Khair Super Market, Housing Colony, Haroonabad, Bahawalnagar</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>St. Raphael’s Institute of Medical & Social Sciences</h5>
           <p>House #: 17, Street #: 2, Nasrat Nagar, Near Naya Nazimabad, Karachi</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>PAKISTAN COMPUTER COLLEGE OF ANIMATION AND MEDIA PRODUCTION</h5>
           <p>Tehsil Sahiwal, District Sargodha</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Milestone Institute of Professional Studies</h5>
           <p>Malik House, Faisalabad Road, Jaranwala, Faisalabad</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Nayab Computer Academy</h5>
           <p>(Adda Aroti), Sandhilianwali Road, Tehsil Pir Mahal, District Toba Tek Singh</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Mechanical Oil & Gas Education System</h5>
           <p>1st Floor, Insaaf Traders, Tanchi Chowk, Abbottabad</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>Basirpur Science Academy</h5>
           <p>Budh Bazaar, Solang, Saleh Town, Basirpur</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>LIFE DIGITAL SOLUTION</h5>
           <p>HUJJAN, KOTMOMAN, Sargodha</p>
       </div>

       <div class="partner-card hidden-card" style="display:none;">
           <h5>SMART Institute of Computer</h5>
           <p>Bhabra, KOTMOMAN, Sargodha</p>
       </div>
      
       <!-- Add all remaining institutes similarly -->
   </section>
   <div class="text-center mt-4">
    <button class="btn btn-success btn-lg" id="showMoreBtn">Show More<i class="fa-solid fa-arrow-right-long"></i></button>
</div><br>
<style>
  body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

.page-header {
    text-align: center;
    padding: 50px 20px;
    background-color: #007F3F;
    color: #fff;
}

.page-header h1 {
    font-size: 2.5rem;
    margin-bottom: 10px;
}

.page-header p {
    font-size: 1.1rem;
    margin: 0;
}

.card-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    padding: 40px 20px;
    max-width: 1200px;
    margin: auto;
}

.partner-card {
    background-color: #fff;
    border-radius: 12px;
    padding: 25px 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: none; /* hide initially for "Show More" */
}

.partner-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
}

.partner-card h5 {
    color: #007F3F;
    font-weight: 600;
    margin-bottom: 10px;
    font-size: 1.1rem;
}

.partner-card p {
    color: #555;
    margin-bottom: 0;
    font-size: 0.95rem;
}

/* Desktop/Tablet Adjustments */
@media (max-width: 992px) {
    .card-container {
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 15px;
        padding: 30px 15px;
    }

    .partner-card {
        padding: 20px 15px;
    }

    .partner-card h5 {
        font-size: 1rem;
    }

    .partner-card p {
        font-size: 0.9rem;
    }
}

/* Mobile: 1 card per row */
@media (max-width: 576px) {
    .card-container {
        grid-template-columns: 1fr;
        padding: 20px 10px;
        gap: 15px;
    }

    .partner-card {
        padding: 15px 10px;
    }

    .partner-card h5 {
        font-size: 1rem;
    }

    .partner-card p {
        font-size: 0.9rem;
    }

    .page-header h1 {
        font-size: 1.8rem;
    }

    .page-header p {
        font-size: 1rem;
    }
}

/* Show More Button */
.text-center {
    text-align: center;
    margin-top: 20px;
}

#showMoreBtn {
    padding: 12px 30px;
    font-size: 1.1rem;
    border-radius: 8px;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const btn = document.getElementById("showMoreBtn");
    const hiddenCards = document.querySelectorAll(".hidden-card");
    let currentIndex = 0;
    const cardsPerClick = 12;

    // Initially show first 12 cards
    for (let i = 0; i < cardsPerClick && i < hiddenCards.length; i++) {
        hiddenCards[i].style.display = "block";
        currentIndex++;
    }

    btn.addEventListener("click", () => {
        for (let i = currentIndex; i < currentIndex + cardsPerClick && i < hiddenCards.length; i++) {
            hiddenCards[i].style.display = "block";
        }
        currentIndex += cardsPerClick;
        if (currentIndex >= hiddenCards.length) {
            btn.style.display = "none"; // hide button if all cards are shown
        }
    });
});
</script>
@endsection