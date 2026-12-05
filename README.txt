ASTER CARD DEMO

Render
1. Extract the ZIP. Upload its contents to a GitHub repository.
2. In Render, choose New > Web Service and connect the repository.
3. Choose Docker and the Free instance type. Leave Root Directory blank
   when index.php and Dockerfile are at the top level of the repository.
4. Deploy and open the onrender.com URL. Open Sample Enquiry, choose a
   topic and submit. A confirmation with a DEMO reference should appear.

XAMPP
1. Extract into C:\xampp\htdocs\aster-card-demo.
2. Start Apache and open http://localhost/aster-card-demo/.
   If Apache uses a custom port, include it in the URL.

The sample form POSTs to submit-enquiry.php via AJAX. Opening the endpoint
directly redirects to the form. It uses no database or email.
External Bootstrap, Swiper and font assets need internet access.
