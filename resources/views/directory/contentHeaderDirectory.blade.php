<div class="content-header">
    <div class="row" style="margin-left:30px;">
      <div class="row col-md-9 border" style="padding:auto">
          <img src="{{ asset('storage/icons/folder.png') }}" class="align-middle" style="width:30px;margin-right:10px" alt="Folder">
          <!-- <div style="width:4px;background-color:#000;margin:5px" class="border"></div> -->
          <h6 class="lead align-middle" style="font-size:14pt;padding-top:3px"><?php $p = explode("/",$directory);
          if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on')   
                $url = "https://";   
          else  
                $url = "http://";   
          // Append the host(domain name, ip) to the URL.   
          $url.= $_SERVER['HTTP_HOST']; 
          // Append the requested resource location to the URL   
          $url.= $_SERVER['REQUEST_URI']; 
          foreach($p as $bread){ 
            $openUrl = explode($bread,str_replace('%20',' ',$url));
            ?>
            <a href="<?php echo $openUrl[0].$bread ?>"> > <?php echo $bread ?></a>
          <?php } 
          ?></h6>
      </div>
      <div class="row col-md-3" style="text-align:right;margin:auto;">
        <button class="btn btn-primary" type="button" onclick="refresh()" style="margin-right:10px">Refresh</button>
        <div class="dropdown" <?php if($isFile){ echo "hidden"; } ?>>
          <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
            New <i class="nav-icon fas fa-plus-circle" style="color:blue"></i>
          </button>
          <div style="margin-left:-100px" class="dropdown-menu" aria-labelledby="dropdownMenuButton">
            <a class="dropdown-item {{$modal_add}}" title="Tambah Folder Baru" href={{ $addFolder }} id="addFolder">Folder</a>
            <a class="dropdown-item {{$modal_add}}"  title="Tambah File Baru" href={{ $addFile }} id="addFile" >File</a>
          </div>
        </div>
        
      </div>
    </div>
</div>