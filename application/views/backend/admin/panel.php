<?php $id = $this->session->userdata('login_user_id');?>

<style>
/* ===== PREMIUM SCHOOL DASHBOARD ===== */

.content-w,
.content-i,
.content-box {
    background: #f4f6fb !important;
}

.content-box {
    padding: 24px !important;
}

/* Header */
.breadcrumb {
    background: #ffffff !important;
    padding: 18px 24px !important;
    border-bottom: 1px solid #e9edf4;
}

.logoutleft span {
    color: #172b4d !important;
    font-weight: 700;
    font-size: 17px;
}

.logout a {
    color: #334155 !important;
    font-weight: 600;
}

/* Statistics cards */
.element-box.infodash {
    background: #ffffff !important;
    border: 1px solid #edf0f5 !important;
    border-radius: 16px !important;
    padding: 26px 18px !important;
    box-shadow: 0 5px 20px rgba(31,45,61,.06) !important;
    transition: all .25s ease;
    min-height: 145px;
    overflow: hidden;
    position: relative;
}

.element-box.infodash:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(31,45,61,.12) !important;
}

.element-box.infodash .value {
    font-size: 34px !important;
    font-weight: 800 !important;
    color: #172b4d !important;
    margin-bottom: 8px;
}

.element-box.infodash .label {
    color: #718096 !important;
    font-size: 14px !important;
    font-weight: 600 !important;
}

.element-box.infodash .bg-icon {
    opacity: .12 !important;
    font-size: 65px;
}

/* Different accent colors */
.element-box.infodash.primary {
    border-top: 4px solid #4776e6 !important;
}

.element-box.infodash.secondary {
    border-top: 4px solid #805ad5 !important;
}

.element-box.infodash.green {
    border-top: 4px solid #16a085 !important;
}

.element-box.infodash.orange {
    border-top: 4px solid #ed8936 !important;
}

/* Main dashboard panels */
.pipeline.white {
    background: #ffffff !important;
    border: 1px solid #e9edf4 !important;
    border-radius: 16px !important;
    box-shadow: 0 5px 20px rgba(31,45,61,.05) !important;
    overflow: hidden;
    margin-bottom: 22px;
}

.pipeline-header {
    padding: 19px 20px !important;
    border-bottom: 1px solid #edf0f5;
}

.pipeline-name {
    color: #172b4d !important;
    font-size: 16px !important;
    font-weight: 700 !important;
}

/* Noticeboard cards */
.pipeline.white .pipeline.white {
    border-radius: 12px !important;
    box-shadow: 0 3px 12px rgba(31,45,61,.06);
}

.pipeline.white .pipeline.white:hover {
    transform: translateY(-3px);
    transition: .2s ease;
}

/* Online users */
.user-w {
    padding: 12px !important;
    border-bottom: 1px solid #edf0f5 !important;
}

.user-avatar {
    border-radius: 50% !important;
    overflow: hidden;
}

.user-title {
    color: #26364d !important;
    font-weight: 700 !important;
}

.user-role {
    color: #8793a5 !important;
}

/* Buttons */
.btn-primary {
    background: #4776e6 !important;
    border-color: #4776e6 !important;
    border-radius: 8px !important;
}

.btn {
    font-weight: 600;
}

/* Carousel */
#myCarousel {
    border-radius: 16px !important;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(31,45,61,.08);
    margin-bottom: 25px !important;
}

#myCarousel img {
    object-fit: cover;
}

/* Footer */
.footy {
    background: #ffffff !important;
    border-top: 1px solid #e9edf4;
    padding: 20px !important;
}

.schoollogo span,
.schoolinfo span {
    color: #64748b !important;
}

/* Responsive layout */
@media(max-width: 767px) {
    .content-box {
        padding: 12px !important;
    }

    .element-box.infodash {
        margin-bottom: 15px;
    }

    .element-box.infodash .value {
        font-size: 27px !important;
    }
}

/* Final professional dashboard refinements */
.content-box {
    max-width: 1600px;
    margin: 0 auto;
}

.element-box.infodash {
    display: flex;
    flex-direction: column;
    justify-content: center;
    border-radius: 14px !important;
}

.element-box.infodash .value {
    letter-spacing: -1px;
}

.pipeline.white {
    border-radius: 14px !important;
}

.pipeline-header {
    background: #fbfcff;
}

.pipeline-name {
    letter-spacing: .2px;
}

.legendy {
    padding: 14px 18px;
}

@media(max-width:767px) {
    .row.m-t > .col-sm-2 {
        width: 50%;
        float: left;
    }
}
</style>


    <div class="content-w">
        <ul class="breadcrumb hidden-xs-down hidden-sm-down">
            <div class="logoutleft">
                <span><?php echo $this->db->get_where('settings', array('type' => 'system_name'))->row()->description;?></span>
            </div>
            <div class="logout"><a href="<?php echo base_url();?>login/logout"><span><?php echo get_phrase('logout');?></span><i class="os-icon picons-thin-icon-thin-0040_exit_logout_door_emergency_outside"></i></a></div>
        </ul>
          <div class="content-i">
            <div class="content-box">
                    <div class="row">
                        <div class="col-sm-12">
                            <div id="myCarousel" class="carousel slide m-b" data-ride="carousel">
                                <ol class="carousel-indicators">
                                    <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
                                    <li data-target="#myCarousel" data-slide-to="1"></li>
                                    <li data-target="#myCarousel" data-slide-to="2"></li>
                                </ol>
                    <div class="carousel-inner">
                      <div class="item active">
                        <img src="<?php echo base_url();?>uploads/slider/slider1.png" alt="Slider 1" style="width:100%;">
                      </div>
                      <div class="item">
                        <img src="<?php echo base_url();?>uploads/slider/slider2.png" alt="Slider 2" style="width:100%;">
                      </div>
                      <div class="item">
                        <img src="<?php echo base_url();?>uploads/slider/slider3.png" alt="Slider 3" style="width:100%;">
                      </div>                      
                    <a class="left carousel-control" href="#myCarousel" data-slide="prev">
                    </a>
                    <a class="right carousel-control" href="#myCarousel" data-slide="next">
                    </a>
                    </div>
                  </div>
                      <div class="row">
                        <div class="col-sm-3">
                          <div class="element-box infodash primary centered padded">
                          <div class="bg-icon">
                            <i class="os-icon picons-thin-icon-thin-0710_business_tie_user_profile_avatar_man_male"></i>
                          </div>
                            <div class="value">
                              <?php echo $this->db->count_all_results('admin');?>
                            </div>
                            <div class="label"><?php echo get_phrase('admins');?></div>
                          </div>
                        </div>
                        <div class="col-sm-3">
                          <div class="element-box infodash secondary centered padded">
                            <div class="bg-icon">
                            <i class="os-icon picons-thin-icon-thin-0704_users_profile_group_couple_man_woman"></i>
                            </div>
                            <div class="value">
                              <?php echo $this->db->count_all_results('teacher');?>
                            </div>
                            <div class="label"><?php echo get_phrase('teachers');?></div>
                          </div>
                        </div>
                        <div class="col-sm-3">
                          <div class="element-box infodash green centered padded">
                            <div class="bg-icon">
                            <i class="os-icon picons-thin-icon-thin-0729_student_degree_science_university_school_graduate"></i>
                            </div>
                            <div class="value">
                              <?php echo $this->db->count_all_results('student');?>
                            </div>
                            <div class="label"><?php echo get_phrase('students');?></div>
                          </div>
                        </div>
                        <div class="col-sm-3">
                          <div class="element-box infodash orange centered padded">
                            <div class="bg-icon">
                            <i class="os-icon picons-thin-icon-thin-0703_users_profile_group_two"></i>
                            </div>
                            <div class="value">
                              <?php echo $this->db->count_all_results('parent');?>
                            </div>
                            <div class="label"><?php echo get_phrase('parents');?></div>
                          </div>
                        </div>
                      </div>
                  </div>
                </div>
                
              <!-- Dashboard overview: live module totals -->
              <div class="row m-t">
                <div class="col-sm-2">
                  <div class="element-box infodash primary centered padded">
                    <div class="value"><?php echo $this->db->count_all_results("attendance"); ?></div>
                    <div class="label">Student Attendance Records</div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="element-box infodash secondary centered padded">
                    <div class="value"><?php echo $this->db->count_all_results("teacher_attendance"); ?></div>
                    <div class="label">Teacher Attendance Records</div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="element-box infodash green centered padded">
                    <div class="value"><?php echo $this->db->count_all_results("class"); ?></div>
                    <div class="label">Classes</div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="element-box infodash orange centered padded">
                    <div class="value"><?php echo $this->db->count_all_results("section"); ?></div>
                    <div class="label">Sections</div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="element-box infodash primary centered padded">
                    <div class="value"><?php echo $this->db->count_all_results("exam"); ?></div>
                    <div class="label">Exams</div>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="element-box infodash secondary centered padded">
                    <div class="value"><?php echo $this->db->count_all_results("invoice"); ?></div>
                    <div class="label">Fee Invoices</div>
                  </div>
                </div>
              </div>
              <div class="row m-t">
              <div class="col-sm-6">
              <div class="element-wrapper">
               <div class="pipeline white lined-primary">
                <div class="pipeline-header"><h5 class="pipeline-name"> <?php echo get_phrase('noticeboard');?></h5></div>
                <div class="row">
                <?php 
                    $this->db->limit(3);
                    $this->db->order_by('news_id', 'desc');
                    $news = $this->db->get('news')->result_array();
                    foreach($news as $new):?>
                     <div class="col-sm-4">
                   <a href="<?php echo base_url();?>admin/read/<?php echo $new['news_code'];?>"> <div class="pipeline white lined-<?php if($new['type'] == 'event') echo 'primary'; else echo 'success';?>" style="padding:0px;-webkit-animation:none;">
                    <div style="margin:0px;padding:0px;top:0px;background-image:url(<?php echo base_url();?>uploads/news_images/<?php echo $new['news_code'];?>.jpg);background-size:cover;background-repeat:no-repeat;height:150px;"></div>
                      <div class="pipeline-header" style="margin-top:-7rem;padding:1.5rem;">
                        <h5 class="pipeline-name" style="background:rgba(0, 0, 0, 0.4);color:white"><?php echo $new['title'];?></h5>
                        <div class="pipeline-header-numbers" >
                          <div class="pipeline-count" style="background:rgba(0, 0, 0, 0.4);color:white">
                            <?php echo $new['date'];?>
                          </div>
                          <div class="text-right">
                            <?php if($new['type'] == "news"):?>
                                <a class="btn nc btn-round btn-sm btn-primary text-left" style="text-transform:uppercase;color:white;"><?php echo get_phrase('news');?></a>
                            <?php endif;?>
                            <?php if($new['type'] == "event"):?>
                                <a class="btn nc btn-round btn-sm btn-secondary text-left" style="text-transform:uppercase;color:white;"><?php echo get_phrase('event');?></a>
                            <?php endif;?>
                          </div>
                        </div>
                      </div>
                          <div style="padding:0 1.5rem 1.5rem 1.5rem;">
                            <p><?php echo substr($new['description'], 0, 70) . '...';?></p>
                          </div>
                        </div></a>
                        </div>
                <?php endforeach;?>
                    </div><div class="legendy"><span><a class="btn btn-rounded btn-sm btn-primary" style="text-transform:uppercase;color:white;" href="<?php echo base_url();?>admin/news/"><?php echo get_phrase('view_more');?></a></span></div>
                    </div>
                   </div>
                   </div>
                   <div class="col-sm-6">
                  <div class="element-wrapper">
                    <div class="pipeline white lined-secondary">
          <div class="pipeline-header">
                <h5 class="pipeline-name"><?php echo get_phrase('pending_users');?></h5>
          </div>
          <div class="full-chat-w">
            <div class="full-chat-middle">
            <div class="chat-content-w min">
            <div class="chat-content min">
          <div class="users-list-w">
          <?php $pending_users = $this->db->get('pending_users')->result_array();
            foreach($pending_users as $row):
          ?>
            <div class="user-w">
              <div class="user-avatar-w">
                <div class="user-avatar">
                  <img alt="" src="<?php echo base_url();?>uploads/user.jpg">
                </div>
              </div>
              <div class="user-name">
                <h6 class="user-title"><?php echo $row['name'];?></h6>
                <div class="user-role">
                    <?php if($row['type'] == 'student'):?>
                        <a class="btn nc btn-sm btn-rounded btn-secondary" href="<?php echo base_url();?>admin/admissions/"><?php echo get_phrase('student');?></a>
                    <?php endif;?>
                    <?php if($row['type'] == 'parent'):?>
                        <a class="btn nc btn-sm btn-rounded btn-purple" href="<?php echo base_url();?>admin/admissions/"><?php echo get_phrase('parent');?></a>
                    <?php endif;?>
                    <?php if($row['type'] == 'teacher'):?>
                        <a class="btn nc btn-sm btn-rounded btn-success" href="<?php echo base_url();?>admin/admissions/"><?php echo get_phrase('teacher');?></a>
                    <?php endif;?>
                </div>
              </div>              
            <div class="user-action min">
                <a href="<?php echo base_url();?>admin/admissions/"><i class="os-icon picons-thin-icon-thin-0701_user_profile_avatar_man_male" style="font-weight:bold"></i></a>
              </div>
            </div>
        <?php endforeach;?>
                </div>
                </div>
                </div>
                </div>
          </div>
        </div>
                  </div>
                </div>
<div class="col-sm-4">
                   <div class="element-wrapper">
                    <div class="pipeline white lined-success">
                        <div class="pipeline-header">
                            <h5 class="pipeline-name">
                              <?php echo get_phrase('online_users');?> <br><small>(<?php echo get_phrase('last_5_minutes');?>)</small>
                            </h5>
                          </div>
                          <?php 
                      // CodeIgniter session is already initialized.
                      $session    = session_id();
                      $time       = time();
                      $time_check = $time-300;
                      $this->db->where('session', $session);
                      $count = $this->db->get('online_users')->num_rows();
                      if($count == 0)
                      { 
                        $data['time'] = $time;
                        $data['type'] = $this->session->userdata('login_type');
                        $data['id_usuario'] = $this->session->userdata('login_user_id');
                                                $data['gp'] = $this->session->userdata('login_user_id')."-".$this->session->userdata('login_type');
                        $data['session'] = $session;
                        $this->db->insert('online_users',$data);
                      }
                      else 
                      {
                        $data['session'] = $session;
                        $data['time'] = $time;
                                                $data['gp'] = $this->session->userdata('login_user_id')."-".$this->session->userdata('login_type');
                        $data['id_usuario'] = $this->session->userdata('login_user_id');
                        $data['type'] = $this->session->userdata('login_type');
                        $this->db->where('session', $session);
                        $this->db->update('online_users', $data);
                      }  
                      $this->db->where('time <', $time_check);
                      $this->db->delete('online_users');
                    ?>          
                        <div class="full-chat-w">
                        <div class="full-chat-middle">
                        <div class="chat-content-w min">
                        <div class="chat-content min">  
                            <div class="users-list-w">
                            <?php  
                                                                        $this->db->distinct();
                                                                        $this->db->select('gp, type, id_usuario');
                                                                        $usuarios = $this->db->get('online_users')->result_array();
                                    foreach($usuarios as $row):
                                ?>
                                    <div class="user-w with-status min status-green">
                                        <div class="user-avatar-w min">
                                            <div class="user-avatar" >
                                                <img alt="" src="<?php echo $this->crud_model->get_image_url($row['type'], $row['id_usuario']);?>">
                                            </div>
                                        </div>
                                        <div class="user-name">
                                            <h6 class="user-title min"><?php echo $this->db->get_where($row['type'], array($row['type']."_id" => $row['id_usuario']))->row()->name;?></h6>
                                            <div class="user-role min">
                                                <?php if($row['type'] == 'student'):?>
                                                    <a class="btn nc btn-sm btn-rounded btn-secondary" href="#"><?php echo get_phrase('student');?></a>
                                                <?php endif;?>
                                                <?php if($row['type'] == 'parent'):?>
                                                    <a class="btn nc btn-sm btn-rounded btn-purple" href="#"><?php echo get_phrase('parent');?></a>
                                                <?php endif;?>
                                                <?php if($row['type'] == 'admin'):?>
                                                    <a class="btn nc btn-sm btn-rounded btn-primary" href="#"><?php echo get_phrase('admin');?></a>
                                                <?php endif;?>
                                                <?php if($row['type'] == 'teacher'):?>
                                                    <a class="btn nc btn-sm btn-rounded btn-success" href="#"><?php echo get_phrase('teacher');?></a>
                                                <?php endif;?>
                                            </div>
                                        </div>            
                                        <div class="user-action min">
                                            <?php $data = $row['type'] ."-".$row['id_usuario'];
                                                  $send_data = base64_encode($data);
                                            ?>
                                            <a href="<?php echo base_url();?>admin/message/message_new/<?php echo $send_data;?>"><i class="os-icon picons-thin-icon-thin-0319_email_mail_post_card" style="font-weight:bold"></i></a>
                                        </div>
                                    </div>
                                <?php endforeach;?>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
              </div> 
            </div>
        </div>      
        <div class="row">
                <div class="col-sm-4">
<div id="panel">
                  <div class="element-wrapper">
                <?php echo form_open(base_url() . 'admin/polls/response/' , array('enctype' => 'multipart/form-data'));?>
        <?php 
          $polls = $this->db->get_where('polls', array('status' => 1))->result_array();
          foreach($polls as $row):
        ?>
        <?php if($row['user'] == 'admin' || $row['user'] == 'all'):?>
            <?php 
                $type = 'admin';
                $id = $this->session->userdata('login_user_id');
                $user = $type. "-".$id;
                $query = $this->db->get_where('poll_response', array('poll_code' => $row['poll_code'], 'user' => $user));
            ?>
            <?php if($query->num_rows() <= 0):?>
            <div class="pipeline white lined-warning">
              <div class="pipeline-header">
              <h5 class="pipeline-name"><?php echo $row['question'];?></h5>
           <div class="pipeline-header-numbers">
           <div class="pipeline-count"><?php echo $row['date'];?></div>
           <div class="text-right">
           <input type="hidden" name="poll_code" id="poll_code" value="<?php echo $row['poll_code'];?>">
            <a class="btn nc btn-round btn-sm btn-warning text-left" style="text-transform:uppercase;color:white;"><?php echo get_phrase('polls');?></a>
           </div>
           </div>
          </div>
            <div class="element-box-content example-content">
              <div class="col-sm-12">
              <?php 
                $array = ( explode(',' , $row['options']));
                for($i = 0 ; $i<count($array)-1; $i++):
              ?>
                  <div class="form-check">
                    <label class="form-check-label">
                    <input class="form-check-input" name="answer" id="answer" type="radio" value="<?php echo $array[$i];?>"><?php echo $array[$i];?></label>
                  </div>
                <?php endfor;?>
              </div>
              <div class="form-buttons-w">
                <button class="btn btn-primary" type="button" id="add"> <?php echo get_phrase('send');?></button>
              </div>        
            </div>
          </div>
            <?php endif;?>
            <?php if($query->num_rows() > 0):?>
          <div class="pipeline white lined-warning">
            <div class="pipeline-header">
              <h5 class="pipeline-name"><?php echo $row['question'];?></h5>
              <div class="pipeline-header-numbers">
              <div class="pipeline-count"><?php echo $row['date'];?></div>
              <div class="text-right">
                <a class="btn btn-round btn-sm btn-warning text-left" style="text-transform:uppercase;color:white;"><?php echo get_phrase('polls');?></a>
              </div>
           </div>
          </div>
        <div class="element-box-content example-content">
            <?php 
              $this->db->where('poll_code', $row['poll_code']);
              $polls = $this->db->count_all_results('poll_response');
              $array = ( explode(',' , $row['options']));
              $questions = count($array)-1;
              $op = 0;
              for($i = 0 ; $i<count($array)-1; $i++):
            ?>
            <div class="row">
            <?php 
            $this->db->group_by('poll_code');
            $po = $this->db->get_where('poll_response', array('poll_code' => $row['poll_code']))->result_array();
              foreach($po as $p):
            ?>
              <div class="col-sm-12">
                <div class="os-progress-bar">
                  <div class="bar-labels">
                    <div class="bar-label-left">
                    <?php 
                        $this->db->where('answer', $array[$i]);
                        $res = $this->db->count_all_results('poll_response');
                    ?>
                      <span><?php echo $array[$i];?></span>
                    </div>
                    <?php 
                      $response = $res/$polls;
                      $response2 = $response*100;
                    ?>
                    <div class="bar-label-right">
                      <span class="color-primary"><?php echo round($response2);?>/100%</span>
                    </div>
                  </div>         
                  <div class="progress">
            <div aria-valuemax="100" aria-valuemin="0" aria-valuenow="33" class="progress-bar progress-bar-striped bg-success" role="progressbar" style="width: <?php echo $response2;?>%"></div>
                  </div>
                </div>
                </div>
              <?php endforeach;?>
              </div>
              <?php endfor;?>
              </div>
            </div>
            <?php endif;?>
            <?php endif;?>
          <?php endforeach;?>
</div>
          <?php echo form_close();?>
                </div>
            </div>
                  
              
              </div>
          </div>
          </div>          
          <?php
$dash_months = $this->db->query("SELECT DATE_FORMAT(FROM_UNIXTIME(CAST(`timestamp` AS UNSIGNED)), '%Y-%m') AS month, COUNT(*) AS total FROM teacher_attendance GROUP BY month ORDER BY month ASC")->result_array();
$dash_status = $this->db->query("SELECT SUM(CASE WHEN status='1' THEN 1 ELSE 0 END) AS present_count, SUM(CASE WHEN status='2' THEN 1 ELSE 0 END) AS absent_count, SUM(CASE WHEN status='3' THEN 1 ELSE 0 END) AS late_count, SUM(CASE WHEN status IS NULL OR status='' THEN 1 ELSE 0 END) AS unmarked_count FROM teacher_attendance")->row_array();
$dash_fees = $this->db->query("SELECT COUNT(*) AS total_invoices, COALESCE(SUM(amount),0) AS total_amount, COALESCE(SUM(amount_paid),0) AS paid_amount FROM invoice")->row_array();
?>
<div id="dashboard-analytics-section" class="row" style="margin:25px 0;">
  <div class="col-sm-12">
    <h4 style="font-weight:700;margin:10px 0 20px;">School Analytics</h4>
  </div>
  <div class="col-sm-8">
    <div class="pipeline white" style="padding:22px;margin-bottom:20px;">
      <h5 class="pipeline-name">Monthly Teacher Attendance</h5>
      <div id="teacherAttendanceChart" style="height:280px;"></div>
      <?php if(empty($dash_months)): ?>
        <p>No attendance records available yet.</p>
      <?php endif; ?>
    </div>
  </div>
  <div class="col-sm-4">
    <div class="pipeline white" style="padding:22px;margin-bottom:20px;">
      <h5 class="pipeline-name">Attendance Status</h5>
      <div id="teacherStatusChart" style="height:230px;"></div>
      <p style="font-size:12px;color:#777;">Present, Absent, Late and Not Marked</p>
    </div>
  </div>
  <div class="col-sm-12">
    <div class="pipeline white" style="padding:22px;margin-bottom:20px;">
      <h5 class="pipeline-name">Fee Collection Overview</h5>
      <div class="row">
        <div class="col-sm-4"><h6>Total Invoices</h6><h3><?php echo (int)$dash_fees['total_invoices']; ?></h3></div>
        <div class="col-sm-4"><h6>Total Fee Amount</h6><h3><?php echo number_format((float)$dash_fees['total_amount'],2); ?></h3></div>
        <div class="col-sm-4"><h6>Amount Collected</h6><h3><?php echo number_format((float)$dash_fees['paid_amount'],2); ?></h3></div>
      </div>
      <?php if((int)$dash_fees['total_invoices']===0): ?>
        <p style="color:#777;">No fee invoices have been recorded yet. Figures will update when invoices are added.</p>
      <?php endif; ?>
    </div>
  </div>
</div>
<script>
window.schoolTeacherMonths = <?php echo json_encode($dash_months); ?>;
window.schoolTeacherStatus = <?php echo json_encode($dash_status); ?>;
</script>
<div class="footy padded">
            <div class="schoollogo">
              <img alt="" src="<?php echo base_url();?>uploads/logo.png"><span><?php echo $this->db->get_where('settings', array('type' => 'system_name'))->row()->description;?></span>
            </div>
            <div class="schoolinfo">
              <span><?php echo $this->db->get_where('settings', array('type' => 'system_email'))->row()->description;?></span><span><?php echo $this->db->get_where('settings', array('type' => 'phone'))->row()->description;?></span><a href="<?php echo $this->db->get_where('settings', array('type' => 'facebook'))->row()->description;?>" target="_blank"><i class="picons-social-icon-facebook"></i></a><a href="<?php echo $this->db->get_where('settings', array('type' => 'twitter'))->row()->description;?>" target="_blank"><i class="picons-social-icon-twitter"></i></a><a href="<?php echo $this->db->get_where('settings', array('type' => 'instagram'))->row()->description;?>" target="_blank"><i class="picons-social-icon-instagram"></i></a><a href="<?php echo $this->db->get_where('settings', array('type' => 'youtube'))->row()->description;?>" target="_blank"><i class="picons-social-icon-youtube"></i></a>
            </div>
          </div>
          </div>



<script>
    var post_message        =   '<?php echo get_phrase('thank_you_polls');?>';
    $(document).ready(function()
    {
      $("#add").click(function()
      {
        answer = $('input[name=answer]:checked').val();
        poll_code= $("#poll_code").val();
        if(answer!="" && poll_code!="")
        {
            $.ajax({url:"<?php echo base_url();?>admin/polls/response/",type:'POST',data:{answer:answer,poll_code:poll_code},success:function(result)
            {
                 $('#panel').load(document.URL + ' #panel');
                 $("#message").val('');
                 toastr.success(post_message, "Success");
            }});
        }
      });
    });
</script>