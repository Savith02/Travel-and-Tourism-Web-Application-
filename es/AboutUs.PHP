<?php

$servername = "localhost";
$username = "root";
$password = "";
$db="travel";


// Create connection
$conn = new mysqli($servername, $username, $password, $db);

// Check connection
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}
else{echo "Connected successfully";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us</title>
  <link rel="stylesheet" href="\es\styless\about.css">
  <?php include 'header.php';?>
</head>

<body>
  <hr>

  <main>
    <table>

      <tr>
        <th>
          <h2>About Us</h2>
        </th>

        <th>
          <h2>Philosophy</h2>

        </th>

        <th>
          <h2>Directors</h2>

        </th>
        <th>
          <h2>history</h2>
        </th>
      </tr>
      <tr>
        <td>
          <p>At Travel holidays , we're passionate about bridging the gap between innovation and accessibility. Our
            journey began with a simple idea: to create a platform where individuals from all walks of life could engage
            with cutting-edge technology and ideas without barriers.
          </p>
        </td>
        <td>
          <p>At Travel holidays, our philosophy revolves around the belief that knowledge should be accessible to all,
            irrespective of background or expertise. We advocate for a culture of continuous learning and exploration,
            where curiosity is celebrated and barriers to entry are dismantled. By embracing diversity and fostering
            inclusivity, we strive to create an environment where every individual can thrive and contribute to the
            collective pursuit of innovation and enlightenment. Our commitment to excellence and collaboration drives us
            to push the boundaries of what's possible, as we seek to empower and inspire our community to reach new
            heights of understanding and achievement.</p>
        </td>
        <td>
          <p>
            Our board of directors is comprised of a diverse group of visionaries, each bringing a unique set of skills
            and perspectives to the table. With decades of combined experience in various industries ranging from
            technology and finance to marketing and operations, our directors play a pivotal role in steering the
            strategic direction of our organization. Their unwavering dedication to excellence, coupled with a
            forward-thinking mindset, ensures that we stay at the forefront of innovation while upholding our core
            values of integrity, inclusivity, and transparency. Together, they guide our team with wisdom and foresight,
            driving us towards our mission of empowering individuals and communities through accessible technology and
            knowledge.
          </p>
        </td>
        <td>
          <p>
            Since our inception in 2020, we've embarked on an inspiring journey fueled by a shared passion for
            innovation and inclusivity. From humble beginnings, we've grown into a pioneering force in the digital
            landscape, constantly adapting and evolving to meet the ever-changing needs of our users. Over the years,
            we've overcome challenges, celebrated milestones, and forged meaningful connections with our community. As
            we reflect on our history, we're proud of how far we've come, yet humbled by the endless possibilities that
            lie ahead. With each chapter, we write a new story, guided by our core values of creativity, collaboration,
            and excellence.
          </p>
        </td>
      </tr>

      <tr>
        <td>
          <p>
            What started as a small team's vision has blossomed into a thriving community-driven hub, where creativity
            flourishes and connections are forged. With a relentless focus on user experience and inclusivity, we strive
            to empower our users to explore, learn, and grow in a digital landscape that's constantly evolving.

            Driven by our commitment to excellence, we're dedicated to fostering a culture of collaboration and
            learning. From our developers and designers to our content creators and support staff, every member of our
            team shares a common goal: to provide our users with unparalleled value and support. Whether you're a
            seasoned tech enthusiast or just starting your journey, we're here to accompany you every step of the way.
            Join us as we continue to push the boundaries of possibility and shape the future of online innovation
            together.
          </p>
        </td>

        <td colspan="3">
          <img src="\es\images\aboutus.jpg" width="1000" alt="flight" class="large-image">
        </td>
      </tr>
      </section>
    </table>
    <hr>
  </main>

  <footer>
  <?php include 'footer.php';?>
  </footer>
</body>

</html>