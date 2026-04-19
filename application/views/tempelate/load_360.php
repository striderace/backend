<!doctype html>
<html lang="en-US">

<head>
    <meta content="text/html; charset=utf-8" http-equiv="Content-Type" />
    <title>360 video</title>
    <meta name="description" content="New Account Email Template.">
    <style>
        #mv-demo{
            width: 500px;
            height: 500px;
        }
    </style>
    <script src="https://aframe.io/releases/0.8.0/aframe.min.js"></script> 
</head>

<body>
   

  <h3>This is a website with an embedded 360</h3>
  Here is an embedded 360 photo!
  <p><p align="center">
<iframe height="350px" width="75%" allowfullscreen="true" src="https://momento360.com/e/u/a9b53aa8f8b0403ba7a4e18243aabc66"></iframe>
<br>
<hr>
<br>
<h1>iframe</h1>
 
    <!-- <a-scene>
        <a-sky src="<?php echo base_url('assets/images/Home.png'); ?>"></a-sky>
    </a-scene>  -->
<br>
<h3>This is a website with an embedded 360</h3><br>
<hr> <a href="https://www.google.com/local/place/fid/0x395e84f35399bd6f:0x230d6fd643aaa5e3/photosphere?iu=https://lh5.googleusercontent.com/p/AF1QipOxmkeH_s6qwUjPUO-YvzhugmXOIdXOclm9q_fA%3Dw160-h106-k-no-pi-0-ya171.77-ro-0-fo100&ik=CAoSLEFGMVFpcE94bWtlSF9zNnF3VWpQVU8tWXZ6aHVnbVhPSWRYT2NsbTlxX2ZB" target="_blank" title="">view street</a> <br>
<iframe height="350px" width="75%" allowfullscreen="true" src="https://www.google.com/local/place/fid/0x395e84f35399bd6f:0x230d6fd643aaa5e3/photosphere?iu=https://lh5.googleusercontent.com/p/AF1QipOxmkeH_s6qwUjPUO-YvzhugmXOIdXOclm9q_fA%3Dw160-h106-k-no-pi-0-ya171.77-ro-0-fo100&ik=CAoSLEFGMVFpcE94bWtlSF9zNnF3VWpQVU8tWXZ6aHVnbVhPSWRYT2NsbTlxX2ZB"></iframe>


<br>
<hr>
<h1>GLB file viwer</h1>

<!-- Import the component -->
<script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
<script nomodule src="https://unpkg.com/@google/model-viewer/dist/model-viewer-legacy.js"></script>
<!-- Use it like any other HTML element -->
<model-viewer id="mv-demo" shadow-intensity="1" src="<?php echo base_url('assets/glb/glass.glb'); ?>"
alt="A 3D model of an astronaut" auto-rotate camera-controls
poster="<?php echo base_url('assets/glb/glass.glb'); ?>"></model-viewer>



</body>

</html>