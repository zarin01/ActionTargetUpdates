<?php
/*
 * Template Name: Range Builder 2
 * 12/16/2024
 * Amir Sadeghian Amirs@razorrank.com
 *
*/
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
get_header();

function showStep(){

}
while ( have_posts() ) :
	the_post();
?>
<main id="content" <?php post_class( 'site-main' ); ?>>
	<div class="page-content" style="padding-bottom:80px">
		<?php the_content(); ?>
		<div class="byr-pop">
	   			<div class="byr-pop-in">
		   			<svg class="byr-close" xmlns="http://www.w3.org/2000/svg"  viewBox="0 0 50 50"><path d="M 9.15625 6.3125 L 6.3125 9.15625 L 22.15625 25 L 6.21875 40.96875 L 9.03125 43.78125 L 25 27.84375 L 40.9375 43.78125 L 43.78125 40.9375 L 27.84375 25 L 43.6875 9.15625 L 40.84375 6.3125 L 25 22.15625 Z"/></svg>
		   			<div class="byrp-t1">Build Your Range</div>
		   			<div class="byrp-t2">You have saved content from a previously started range build. Would you like to continue this build or start over?</div>
		   			<div class="byrp-bts">
		   				<span class="byrp-bt byrp-st">Start Over</span>
		   				<span class="byrp-bt byrp-ct">Continue Build</span>
		   			</div>
		   		</div>
		   	</div>
		<div class="byr">
			<div class="mob-bar">
				<div class="mob-bar-l">
					<div class="mob-bt1">Short Build Summary</div>
					<div class="mob-bt2"></div>
				</div>
				<div class="mob-bar-r">See Full Summary</div>
			</div>
			<div class="by-info-panel">
				<span class="by-info-panel-close material-symbols-outlined">close</span>
				<div class="by-info-panel-cont"></div>
			</div>
			<div class="by-in-head">
				<div class="by-in-head1">Industry</div>
				<div class="by-in-head2">Designed for your unique needs</div>
				<?php if(get_field('industry_description','option')): ?>
					<div class="by-in-head3 by-info-trig" data-content-id="industry-desc">Info</div>
					<div class="by-info-content" id="industry-desc"><?=get_field('industry_description','option') ?></div>
				<?php endif; ?>
			</div>
			<div class="by-industries">
				<?php
					$industries = get_posts([
						'post_type'   => 'byr-industry',
						'post_status' => 'publish',
						'numberposts' => -1,
					]);
					foreach ($industries as $industry):
						$industryId = $industry->ID;
						$name = $industry->post_title;
						$image = '';
						if(has_post_thumbnail($industryId)){
							$image = wp_get_attachment_url(get_post_thumbnail_id($industryId),'large');
						}
					    echo '<div id="' . esc_attr(byrSlugMaker($name)) . '"  class="by-industry industry step1-section-anchor" data-slug="'.byrSlugMaker($name).'"  data-name="'.$name.'" style="background-image:url(\''.$image.'\');"><span>'.$name.'</span></div>';
					endforeach;
				?>
	    	</div>
	   		<div class="by-range-options">
	   			<div class="by-op-head">
					<div class="by-op-head1">Range Options</div>
			    </div>
				<div class="by-cols">
					<div class="by-col-l byr-sum desk-sum">
						<div class="sum-wrap">
							<div class="sum-top">
								<div class="sum-head">Range Build Summary</div>
								<div class="sum-tri">
									<span class="sum-tri-industry"></span>
									<span class="sum-tri-size"></span>
									<span class="sum-tri-indooroutdoor"></span>
								</div>
								<div class="sum-stall"></div>
								<div class="sum-stall-img"></div>
								<svg class="mob-sum-close" version="1.1" xmlns="http://www.w3.org/2000/svg" width="10px" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve"><path d="M492,236H276V20c0-11.046-8.954-20-20-20c-11.046,0-20,8.954-20,20v216H20c-11.046,0-20,8.954-20,20s8.954,20,20,20h216 v216c0,11.046,8.954,20,20,20s20-8.954,20-20V276h216c11.046,0,20-8.954,20-20C512,244.954,503.046,236,492,236z"/></g></svg>
							</div>
							<div class="sum-options-head">
								<div class="soh-1">Range Option Summary</div>
								<div class="soh-2" data-alttext="Open Summary"><span>Close Summary</span><svg width="24px" height="24px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><polyline fill="none" points="5 8.5 12 15.5 19 8.5" stroke="#000000" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/></svg></div>
							</div>
							<div class="sum-options-content active">
							    <div class="sum-sec-w">
									<div class="sum-head2">Range Type</div>
									<div class="sum-sec-i sum-group-option"></div>
								</div>
								<div class="sum-sec-w">
									<div class="sum-head2">Shooting Stall Options</div>
									<div class="sum-sec-i sum-group-stall"></div>
								</div>
								<div class="sum-sec-w">
									<div class="sum-head2">Range Management Systems</div>
									<div class="sum-sec-i sum-group-management"></div>
								</div>
								<div class="sum-sec-w">
									<div class="sum-head2">Target Systems</div>
									<div class="sum-sec-i sum-group-target"></div>
								</div>
								<div class="sum-sec-w">
									<div class="sum-head2">Shoot Houses</div>
									<div class="sum-sec-i sum-group-house"></div>
								</div>
								<div class="sum-sec-w">
									<div class="sum-head2">Bullet Traps</div>
									<div class="sum-sec-i sum-group-trap"></div>
								</div>
								<div class="sum-sec-w">
									<div class="sum-head2">Range Configurations</div>
									<div class="sum-sec-i sum-group-safety"></div>
								</div>

								<div class="sum-sec-w">
									<div class="sum-head2">Range Facility</div>
									<div class="sum-sec-i sum-group-facility"></div>
								</div>
							</div>
					   		<div class="byr-form">
					   			<form method="POST" action="/build-range-form/">
					   				<textarea class="byr-details" name="byr-details"></textarea>
					   				<input class="byr-sub" type="submit" name="byr-sub" value="SUBMIT MY RANGE" />
					   			</form>
					   		</div>
						</div>
					</div>
					<div class="by-col-r">
						<?php

								/**************************** Range Type  ****************************/
							$options = get_posts([
								'post_type'   => 'byr-option',
								'post_status' => 'publish',
								'numberposts' => -1,
							]);
							if(!empty($options) && count($options)>0):
								echo '<div class="option-panel">';
									echo '<div class="by-s-head">';
										echo '<div class="by-s-head1">Range Type</div>';
										if(get_field('option_description','option')):
											echo '<div class="by-s-head2 by-info-trig"  data-content-id="descript-option">Info</div>';
											echo '<div class="by-info-content" id="descript-option">'.get_field('option_description','option').'</div>';
										endif;
									echo '</div>';
									echo '<div class="step1-wrap" data-section-name="option" data-multiselect="1">';
										foreach ($options as $option):
											$optionId = $option->ID;
											$optionName = $option->post_title;
											$optionDescription = $option->post_content;
											$optionImage = '';
											if(has_post_thumbnail($optionId)){
												$optionImage = wp_get_attachment_url(get_post_thumbnail_id($optionId),'large');
											}
											
											echo '<div id="' . esc_attr(byrSlugMaker($optionName)) . '"  class="step1 by-step step1-section-anchor" data-name="'.$optionName.'">';
												echo '<div class="st1-cow">';
													echo '<div class="st1-c1">';
														echo (!empty($optionImage))? '<div class="step1-img" style="background-image: url(\''.$optionImage.'\');"></div>' : '';
													echo '</div>';
													echo '<div class="st1-c2">';
														echo (!empty($optionName))? '<span class="step1-title">'.$optionName.'</span>' : '';
														echo '<div class="step1-details by-info-trig"  data-content-id="desc-'.byrSlugMaker($optionName).'">Details</div>';
														echo '<div class="by-info-content" id="desc-'.byrSlugMaker($optionName).'">'.$optionDescription.'</div>';
													echo '</div>';
												echo '</div>';
												echo '<div class="step1-panel step-panel">';
													if(have_rows('option-steps',$optionId)):
														echo '<div class="step2-wrap" data-section-name="option">';
														while(have_rows('option-steps',$optionId)):
															the_row();
															$step2Name = get_sub_field('name');
															$step2Layout = get_sub_field('steplayout');
															$step2Description = get_sub_field('description');
															$step2Image = get_sub_field('image');
															?>
															<div class="step2" data-name="<?=$step2Name ?>">
																<?=(!empty($step2Image))? '<div class="tp-step2-img" style="background-image: url(\''.$step2Image.'\');"></div>' : '' ?>
																<?=(!empty($step2Name))? '<span class="tp-step2-title">'.$step2Name.'</span>' : '' ?>
																<?php  if(!empty($step2Description)): ?>
																	<div class="by-s-head2 by-info-trig tp-detail" data-content-id="descript-<?=byrSlugMaker($step2Name); ?>">Details</div>																	<div class="by-info-content" id="descript-<?=byrSlugMaker($step2Name); ?>"><?=$step2Description ?></div>
																<?php endif; ?>
																<div class="step2-panel step-panel tp-step2-panel">
																	<?php
																		$subStepTitle = get_sub_field('sub_step_title');
																		if($subStepTitle){
																			echo '<div class="tp-steptitle">'.$subStepTitle.'</div>';
																		}
																	?>
																	<?php
																		if(get_sub_field('sub_step')):
																			$stepOptions = get_sub_field('sub_step');
																			$stepOptionsCount = count($stepOptions);
																			$stepOptionsLayout = get_sub_field('layout');
																			$multiselect = get_sub_field('multiselect');
																	?>
																		<div class="by-s-options layout-<?=$stepOptionsLayout?> option-count-<?=$stepOptionsCount?>"  data-section-name="<?=$step2Name ?>" data-group-name="option"  data-multiselect="<?=$multiselect ?>">
																			<?php
																			while(have_rows('sub_step')):
																				the_row();
																				if(get_sub_field('name')):
																					$optionName = get_sub_field('name');
																					$optionDescription = get_sub_field('description');
																					$optionImage = get_sub_field('image');
																					echo '<div class="by-s-option" data-name="'.$optionName.'">';
																						$optionImageURL = '';
																						if(!empty($optionImage)):
																							$optionImageURL = $optionImage['sizes']['large'];
																							echo '<div class="by-s-option-image" style="background-image:url(\''.$optionImageURL.'\');" ></div>';
																						endif;
																						if(!empty($optionName)):
																							echo '<div class="by-s-option-name">'.$optionName.'</div>';
																						endif;
																						if($optionDescription!==''):
																							echo '<div class="step1-details by-info-trig"  data-content-id="'.byrSlugMaker($optionName).'">Details</div>';
																							echo '<div class="by-info-content" id="'.byrSlugMaker($optionName).'">'.$optionDescription.'</div>';
																						endif;
																					echo '</div>';
																				endif;
																			endwhile;
																			?>
																		</div>
																	<?php
																		endif;
																	?>
																</div>
															</div>
															<?php
														endwhile;
														echo '</div>';
													endif;
												echo '</div>';
											echo '</div>';
										endforeach;
									echo '</div>';
								echo '</div>';
							endif;

							/**************************** HOW MANY BAYS ****************************/
							echo '<div class="indooroutdoor-panel">';
								echo '<div class="by-s-head">';
									echo '<div class="by-s-head1">How Many Bays?</div>';
								echo '</div>';
								echo '<div class="by-s-options layout-multi option-count-2" data-section-name="indooroutdoor">';
									echo '<div class="by-s-option" data-name="1 Bay"><div class="by-s-option-name">1 Bay</div></div>';
									echo '<div class="by-s-option" data-name="2 Bays"><div class="by-s-option-name">2 Bays</div></div>';
									echo '<div class="by-s-option" data-name="3+ Bays"><div class="by-s-option-name">3+ Bays</div></div>';
								echo '</div>';
							echo '</div>';

							/**************************** SIZES ****************************/
							$sizes = get_posts([
								'post_type'   => 'byr-size',
								'post_status' => 'publish',
								'numberposts' => -1,
							]);
							if(!empty($sizes) && count($sizes)>0):
								echo '<div class="size-panel">';
									echo '<div class="by-s-head">';
										echo '<div class="by-s-head1">Range Lanes</div>';
										if(get_field('size_description','option')):
											echo '<div class="by-s-head2 by-info-trig"  data-content-id="descript-sizes">Info</div>';
											echo '<div class="by-info-content" id="descript-sizes">'.get_field('size_description','option').'</div>';
										endif;
									echo '</div>';
									echo '<div class="by-s-options" data-section-name="size">';
										foreach ($sizes as $size):
											$sizeId = $size->ID;
											$sizeName = $size->post_title;
											$sizeDescription = $size->post_content;
											$sizeImage = '';
											if(has_post_thumbnail($sizeId)){
												$sizeImage = wp_get_attachment_url(get_post_thumbnail_id($sizeId),'large');
											}
											echo '<div id="' . esc_attr(byrSlugMaker($sizeName)) . '" class="step1-section-anchor"></div>';
											echo '<div class="by-s-option" data-name="'.$sizeName.'">';
												if(!empty($sizeImage)):
													echo '<div class="by-s-option-image" style="background-image:url(\''.$sizeImage.'\');" ></div>';
												endif;
												if(!empty($sizeName)):
													echo '<div class="by-s-option-name">'.$sizeName.'</div>';
												endif;
												if(!empty($sizeDescription)):
													echo '<div class="by-s-option-description">'.$sizeDescription.'</div>';
												endif;
											echo '</div>';
										endforeach;
									echo '</div>';
								echo '</div>';
							endif;

							/**************************** STALLS ****************************/
							$stalls = get_posts([
								'post_type'   => 'byr-stall',
								'post_status' => 'publish',
								'numberposts' => -1,
							]);
							if(!empty($stalls) && count($stalls)>0):
								echo '<div class="stall-panel">';
									echo '<div class="by-s-head">';
										echo '<div class="by-s-head1">Shooting Stalls</div>';
										if(get_field('stall_description','option')):
											echo '<div class="by-s-head2 by-info-trig"  data-content-id="descript-stall">Info</div>';
											echo '<div class="by-info-content" id="descript-stall">'.get_field('stall_description','option').'</div>';
										endif;
									echo '</div>';
									echo '<div class="step1-wrap" data-section-name="stall">';
										foreach ($stalls as $stall):
											$stallId = $stall->ID;
											$stallName = $stall->post_title;
											$stallDescription = $stall->post_content;
											$stallImage = '';
											if(has_post_thumbnail($stallId)){
												$stallImage = wp_get_attachment_url(get_post_thumbnail_id($stallId),'large');
											}
											echo '<div id="' . esc_attr(byrSlugMaker($stallName)) . '" class="step1-section-anchor"></div>';
											echo '<div class="step1 by-step" data-name="'.$stallName.'">';
												echo (!empty($stallImage))? '<div class="step1-img" style="background-image: url(\''.$stallImage.'\');background-size:cover;"></div>' : '';
												echo (!empty($stallName))? '<span class="step1-title">'.$stallName.'</span>' : '';
												if($stallDescription!==''):
													echo '<div class="step1-details by-info-trig"  data-content-id="description-stall-'.$stallId.'">More Details</div>';
													echo '<div class="by-info-content" id="description-stall-'.$stallId.'">'.$stallDescription.'</div>';
												endif;
												echo '<div class="step1-panel step-panel">';
													$stallOptions = get_field('stall-steps',$stallId);
													if(have_rows('stall-steps',$stallId)):
														echo '<div class="step2-wrap"  data-section-name="stall">';
														while(have_rows('stall-steps',$stallId)):
															the_row();
															$step2Name = get_sub_field('name');
															$step2Layout = get_sub_field('steplayout');
															$step2Description = get_sub_field('description');
															$step2Image = get_sub_field('image');
															?>
															<div class="step2"  data-name="<?=$step2Name ?>">
																<?=(!empty($step2Name))? '<span class="step2-title">'.$step2Name.'</span>' : '' ?>
																<?=(!empty($step2Description))? '<span class="step2-desc">'.$step2Description.'</span>' : '' ?>
															</div>
															<div class="step2-panel step-panel">
																<?php
																	if(get_sub_field('sub_step')):
																		$stepOptions = get_sub_field('sub_step');
																		$stepOptionsCount = count($stepOptions);
																		$stepOptionsLayout = get_sub_field('layout');
																		$multiselect = get_sub_field('multiselect');
																?>
																	<div class="by-s-options layout-<?=$stepOptionsLayout?> option-count-<?=$stepOptionsCount?>"  data-section-name="<?=$step2Name ?>" data-group-name="stall"  data-multiselect="<?=$multiselect ?>">
																		<?php
																		while(have_rows('sub_step')):
																			the_row();
																			if(get_sub_field('name')):
																				$optionName = get_sub_field('name');
																				$optionDescription = get_sub_field('description');
																				$optionImage = get_sub_field('image');
																				echo '<div class="by-s-option" data-name="'.$optionName.'">';
																					$optionImageURL = '';
																					if(!empty($optionImage)):
																						$optionImageURL = $optionImage['sizes']['large'];
																						echo '<div class="by-s-option-image" style="background-image:url(\''.$optionImageURL.'\');" ></div>';
																					endif;
																					if(!empty($optionName)):
																						echo '<div class="by-s-option-name">'.$optionName.'</div>';
																					endif;
																					if($optionDescription!==''):
																						echo '<div class="step1-details by-info-trig"  data-content-id="'.byrSlugMaker($optionName).'">Details</div>';
																						echo '<div class="by-info-content" id="'.byrSlugMaker($optionName).'">'.$optionDescription.'</div>';
																					endif;
																				echo '</div>';
																			endif;
																		endwhile;
																		?>
																	</div>
																<?php
																	endif;
																?>
															</div>
															<?php
														endwhile;
														echo '</div>';
													endif;
												echo '</div>';
											echo '</div>';
										endforeach;
									echo '</div>';
								echo '</div>';
							endif;

							/**************************** Range Management Systems ****************************/
							$managements = get_posts([
								'post_type'   => 'range-management-sys',
								'post_status' => 'publish',
								'numberposts' => -1,
							]);
							if(!empty($managements) && count($managements)>0):
								echo '<div class="stall-panel management-panel">';
									echo '<div class="by-s-head">';
										echo '<div class="by-s-head1">Range Management System</div>';
										if(get_field('management_description','option')):
											echo '<div class="by-s-head2 by-info-trig"  data-content-id="descript-management">Info</div>';
											echo '<div class="by-info-content" id="descript-management">'.get_field('management_description','option').'</div>';
										endif;
									echo '</div>';
									echo '<div class="step1-wrap" data-section-name="management">';
										foreach ($managements as $management):
											$managementId = $management->ID;
											$managementName = $management->post_title;
											$managementDescription = $management->post_content;
											$managementImage = '';
											if(has_post_thumbnail($managementId)){
												$managementImage = wp_get_attachment_url(get_post_thumbnail_id($managementId),'large');
											}
											echo '<div id="' . esc_attr(byrSlugMaker($managementName)) . '" class="step1-section-anchor"></div>';
											echo '<div class="step1 by-step" data-name="'.$managementName.'">';
												echo '<div class="st1-cow">';
													echo '<div class="st1-c1">';
														echo (!empty($managementImage))? '<div class="step1-img" style="background-image: url(\''.$managementImage.'\');"></div>' : '';
													echo '</div>';
													echo '<div class="st1-c2">';
														echo (!empty($managementName))? '<span class="step1-title">'.$managementName.'</span>' : '';
														echo '<div class="step1-details by-info-trig"  data-content-id="desc-'.byrSlugMaker($managementName).'">Details</div>';
														echo '<div class="by-info-content" id="desc-'.byrSlugMaker($managementName).'">'.$managementDescription.'</div>';
													echo '</div>';
												echo '</div>';
												echo '<div class="step1-panel step-panel">';
													$managementOptions = get_field('management-steps',$managementId);
													if(have_rows('management-steps',$managementId)):
														echo '<div class="step2-wrap" data-local-group="management" data-section-name="'.$managementName.'">';
														while(have_rows('management-steps',$managementId)):
															the_row();
															$step2Name = get_sub_field('name');
															$step2Layout = get_sub_field('steplayout');
															$step2Description = get_sub_field('description');
															$step2Image = get_sub_field('image');
															?>
															<div class="step2" data-name="<?=$step2Name ?>">
																<?=(!empty($step2Image))? '<div class="tp-step2-img" style="background-image: url(\''.$step2Image.'\');"></div>' : '' ?>
																<?=(!empty($step2Name))? '<span class="step2-title">'.$step2Name.'</span>' : '' ?>
																<?php if (!empty($step2Description)) {
												        		    $descId = byrSlugMaker($step2Name);
																	?>
																	<div class="step2"  data-name="<?=$step2Name ?>">
																		<?=(!empty($step2Description))? '<span class="step2-desc">'.$step2Description.'</span>' : '' ?>
																	</div>
																	<?php
												        		}?>
																<div class="step2-panel step-panel tp-step2-panel">
																	<?php
																		$subStepTitle = get_sub_field('sub_step_title');
																		if($subStepTitle){
																			echo '<div class="tp-steptitle">'.$subStepTitle.'</div>';
																		}
																	?>
																	<?php
																		if(get_sub_field('sub_step')):
																			$stepOptions = get_sub_field('sub_step');
																			$stepOptionsCount = count($stepOptions);
																			$stepOptionsLayout = get_sub_field('layout');
																			$multiselect = get_sub_field('multiselect');
																	?>
																		<div class="by-s-options layout-<?=$stepOptionsLayout?> option-count-<?=$stepOptionsCount?>"  data-section-name="<?=$step2Name ?>" data-group-name="management" data-multiselect="<?=$multiselect ?>">
																			<?php
																			while(have_rows('sub_step')):
																				the_row();
																				if(get_sub_field('name')):
																					$optionName = get_sub_field('name');
																					$optionDescription = get_sub_field('description');
																					$optionImage = get_sub_field('image');
																					echo '<div class="by-s-option"  data-name="'.$optionName.'">';
																						$optionImageURL = '';
																						if(!empty($optionImage)):
																							$optionImageURL = $optionImage['sizes']['large'];
																							echo '<div class="by-s-option-image" style="background-image:url(\''.$optionImageURL.'\');" ></div>';
																						endif;
																						if(!empty($optionName)):
																							echo '<div class="by-s-option-name">'.$optionName.'</div>';
																						endif;
																						if($optionDescription!==''):
																							echo '<div class="step1-details by-info-trig"  data-content-id="'.byrSlugMaker($optionName).'">Details</div>';
																							echo '<div class="by-info-content" id="'.byrSlugMaker($optionName).'">'.$optionDescription.'</div>';
																						endif;
																					echo '</div>';
																				endif;
																			endwhile;
																			?>
																		</div>
																	<?php
																		endif;
																	?>
																</div>
															</div>
															<?php
														endwhile;
														echo '</div>';
													endif;
												echo '</div>';
											echo '</div>';
										endforeach;
									echo '</div>';
								echo '</div>';
							endif;


							/**************************** TARGETS ****************************/
							$targets = get_posts([
								'post_type'   => 'byr-target-system',
								'post_status' => 'publish',
								'numberposts' => -1,
							]);
							if(!empty($targets) && count($targets)>0):
								echo '<div class="stall-panel">';
									echo '<div class="by-s-head">';
										echo '<div class="by-s-head1">Target Systems</div>';
										if(get_field('target_description','option')):
											echo '<div class="by-s-head2 by-info-trig"  data-content-id="descript-target">Info</div>';
											echo '<div class="by-info-content" id="descript-target">'.get_field('target_description','option').'</div>';
										endif;
									echo '</div>';
									echo '<div class="step1-wrap" data-section-name="target"  data-multiselect="1">';
										foreach ($targets as $target):
											$targetId = $target->ID;
											$targetName = $target->post_title;
											$targetDescription = $target->post_content;
											$targetImage = '';
											if(has_post_thumbnail($targetId)){
												$targetImage = wp_get_attachment_url(get_post_thumbnail_id($targetId),'large');
											}
											echo '<div id="' . esc_attr(byrSlugMaker($targetName)) . '" class="step1-section-anchor"></div>';
											echo '<div class="step1 by-step" data-name="'.$targetName.'">';
												echo '<div class="st1-cow">';
													echo '<div class="st1-c1">';
														echo (!empty($targetImage))? '<div class="step1-img" style="background-image: url(\''.$targetImage.'\');"></div>' : '';
													echo '</div>';
													echo '<div class="st1-c2">';
														echo (!empty($targetName))? '<span class="step1-title">'.$targetName.'</span>' : '';
														echo '<div class="step1-details by-info-trig"  data-content-id="desc-'.byrSlugMaker($targetName).'">Details</div>';
														echo '<div class="by-info-content" id="desc-'.byrSlugMaker($targetName).'">'.$targetDescription.'</div>';
													echo '</div>';
												echo '</div>';
												echo '<div class="step1-panel step-panel">';
													$targetOptions = get_field('target-steps',$targetId);
													if(have_rows('target-steps',$targetId)):
														echo '<div class="step2-wrap" data-local-group="target" data-section-name="'.$targetName.'">';
														while(have_rows('target-steps',$targetId)):
															the_row();
															$step2Name = get_sub_field('name');
															$step2Layout = get_sub_field('steplayout');
															$step2Description = get_sub_field('description');
															$step2Image = get_sub_field('image');
															?>
															<div class="step2" data-name="<?=$step2Name ?>">
																<?=(!empty($step2Image))? '<div class="tg-step2-img" style="background-image: url(\''.$step2Image.'\');"></div>' : '' ?>
																<?=(!empty($step2Name))? '<span class="step2-title">'.$step2Name.'</span>' : '' ?>
																<?php if (!empty($step2Description)) {
												        		    $descId = byrSlugMaker($step2Name);
																	?>
																	<div class="step2"  data-name="<?=$step2Name ?>">
																		<?=(!empty($step2Description))? '<span class="step2-desc">'.$step2Description.'</span>' : '' ?>
																	</div>
																	<?php
												        		}?>
																<div class="step2-panel step-panel tg-step2-panel">
																	<?php
																		$subStepTitle = get_sub_field('sub_step_title');
																		if($subStepTitle){
																			echo '<div class="tg-steptitle">'.$subStepTitle.'</div>';
																		}
																	?>
																	<?php
																		if(get_sub_field('sub_step')):
																			$stepOptions = get_sub_field('sub_step');
																			$stepOptionsCount = count($stepOptions);
																			$stepOptionsLayout = get_sub_field('layout');
																			$multiselect = get_sub_field('multiselect');
																	?>
																		<div class="by-s-options layout-<?=$stepOptionsLayout?> option-count-<?=$stepOptionsCount?>"  data-section-name="<?=$step2Name ?>" data-group-name="target" data-multiselect="<?=$multiselect ?>">
																			<?php
																			while(have_rows('sub_step')):
																				the_row();
																				if(get_sub_field('name')):
																					$optionName = get_sub_field('name');
																					$optionDescription = get_sub_field('description');
																					$optionImage = get_sub_field('image');
																					echo '<div class="by-s-option"  data-name="'.$optionName.'">';
																						$optionImageURL = '';
																						if(!empty($optionImage)):
																							$optionImageURL = $optionImage['sizes']['large'];
																							echo '<div class="by-s-option-image" style="background-image:url(\''.$optionImageURL.'\');" ></div>';
																						endif;
																						if(!empty($optionName)):
																							echo '<div class="by-s-option-name">'.$optionName.'</div>';
																						endif;
																						if($optionDescription!==''):
																							echo '<div class="step1-details by-info-trig"  data-content-id="'.byrSlugMaker($optionName).'">Details</div>';
																							echo '<div class="by-info-content" id="'.byrSlugMaker($optionName).'">'.$optionDescription.'</div>';
																						endif;
																					echo '</div>';
																				endif;
																			endwhile;
																			?>
																		</div>
																	<?php
																		endif;
																	?>
																</div>
															</div>
															<?php
														endwhile;
														echo '</div>';
													endif;
												echo '</div>';
											echo '</div>';
										endforeach;
									echo '</div>';
								echo '</div>';
							endif;


							/**************************** Shoot Houses ****************************/
							$houses = get_posts([
								'post_type'   => 'byr-shoot-house',
								'post_status' => 'publish',
								'numberposts' => -1,
							]);
							if(!empty($houses) && count($houses)>0):
								echo '<div class="stall-panel">';
									echo '<div class="by-s-head">';
										echo '<div class="by-s-head1">Shoot Houses</div>';
										if(get_field('houses_description','option')):
											echo '<div class="by-s-head2 by-info-trig"  data-content-id="descript-house">Info</div>';
											echo '<div class="by-info-content" id="descript-house">'.get_field('houses_description','option').'</div>';
										endif;
									echo '</div>';
									echo '<div class="step1-wrap" data-section-name="house"  data-multiselect="1">';
										foreach ($houses as $house):
											$houseId = $house->ID;
											$houseName = $house->post_title;
											$houseDescription = $house->post_content;
											$houseImage = '';
											if(has_post_thumbnail($houseId)){
												$houseImage = wp_get_attachment_url(get_post_thumbnail_id($houseId),'large');
											}
											echo '<div id="' . esc_attr(byrSlugMaker($houseName)) . '" class="step1-section-anchor"></div>';
											echo '<div class="step1 by-step" data-name="'.$houseName.'">';
												echo '<div class="st1-cow">';
													echo '<div class="st1-c1">';
														echo (!empty($houseImage))? '<div class="step1-img" style="background-image: url(\''.$houseImage.'\');"></div>' : '';
													echo '</div>';
													echo '<div class="st1-c2">';
														echo (!empty($houseName))? '<span class="step1-title">'.$houseName.'</span>' : '';
														echo '<div class="step1-details by-info-trig"  data-content-id="desc-'.byrSlugMaker($houseName).'">Details</div>';
														echo '<div class="by-info-content" id="desc-'.byrSlugMaker($houseName).'">'.$houseDescription.'</div>';
													echo '</div>';
												echo '</div>';
												echo '<div class="step1-panel step-panel">';
													$houseOptions = get_field('house-steps',$houseId);
													if(have_rows('house-steps',$houseId)):
														echo '<div class="step2-wrap" data-local-group="house" data-section-name="'.$houseName.'">';
														while(have_rows('house-steps',$houseId)):
															the_row();
															$step2Name = get_sub_field('name');
															$step2Layout = get_sub_field('steplayout');
															$step2Description = get_sub_field('description');
															$step2Image = get_sub_field('image');
															?>
															<div class="step2" data-name="<?=$step2Name ?>">
																<?=(!empty($step2Image))? '<div class="tp-step2-img" style="background-image: url(\''.$step2Image.'\');"></div>' : '' ?>
																<?=(!empty($step2Name))? '<span class="step2-title">'.$step2Name.'</span>' : '' ?>
																<?php if (!empty($step2Description)) {
												        		    $descId = byrSlugMaker($step2Name);
																	?>
																	<div class="step2"  data-name="<?=$step2Name ?>">
																		<?=(!empty($step2Description))? '<span class="step2-desc">'.$step2Description.'</span>' : '' ?>
																	</div>
																	<?php
												        		}?>
																<div class="step2-panel step-panel tp-step2-panel">
																	<?php
																		$subStepTitle = get_sub_field('sub_step_title');
																		if($subStepTitle){
																			echo '<div class="tp-steptitle">'.$subStepTitle.'</div>';
																		}
																	?>
																	<?php
																		if(get_sub_field('sub_step')):
																			$stepOptions = get_sub_field('sub_step');
																			$stepOptionsCount = count($stepOptions);
																			$stepOptionsLayout = get_sub_field('layout');
																			$multiselect = get_sub_field('multiselect');
																	?>
																		<div class="by-s-options layout-<?=$stepOptionsLayout?> option-count-<?=$stepOptionsCount?>"  data-section-name="<?=$step2Name ?>" data-group-name="house" data-multiselect="<?=$multiselect ?>">
																			<?php
																			while(have_rows('sub_step')):
																				the_row();
																				if(get_sub_field('name')):
																					$optionName = get_sub_field('name');
																					$optionDescription = get_sub_field('description');
																					$optionImage = get_sub_field('image');
																					echo '<div class="by-s-option"  data-name="'.$optionName.'">';
																						$optionImageURL = '';
																						if(!empty($optionImage)):
																							$optionImageURL = $optionImage['sizes']['large'];
																							echo '<div class="by-s-option-image" style="background-image:url(\''.$optionImageURL.'\');" ></div>';
																						endif;
																						if(!empty($optionName)):
																							echo '<div class="by-s-option-name">'.$optionName.'</div>';
																						endif;
																						if($optionDescription!==''):
																							echo '<div class="step1-details by-info-trig"  data-content-id="'.byrSlugMaker($optionName).'">Details</div>';
																							echo '<div class="by-info-content" id="'.byrSlugMaker($optionName).'">'.$optionDescription.'</div>';
																						endif;
																					echo '</div>';
																				endif;
																			endwhile;
																			?>
																		</div>
																	<?php
																		endif;
																	?>
																</div>
															</div>
															<?php
														endwhile;
														echo '</div>';
													endif;
												echo '</div>';
											echo '</div>';
										endforeach;
									echo '</div>';
								echo '</div>';
							endif;


							/**************************** BULLET TRAPS ****************************/
							$traps = get_posts([
								'post_type'   => 'byr-trap',
								'post_status' => 'publish',
								'numberposts' => -1,
							]);
							if(!empty($traps) && count($traps)>0):
								echo '<div class="stall-panel">';
									echo '<div class="by-s-head">';
										echo '<div class="by-s-head1">Bullet Traps</div>';
										if(get_field('bullettrap_description','option')):
											echo '<div class="by-s-head2 by-info-trig"  data-content-id="descript-trap">Info</div>';
											echo '<div class="by-info-content" id="descript-trap">'.get_field('bullettrap_description','option').'</div>';
										endif;
									echo '</div>';
									echo '<div class="step1-wrap" data-section-name="trap" data-multiselect="1">';
										foreach ($traps as $trap):
											$trapId = $trap->ID;
											$trapName = $trap->post_title;
											$trapDescription = $trap->post_content;
											$trapImage = '';
											if(has_post_thumbnail($trapId)){
												$trapImage = wp_get_attachment_url(get_post_thumbnail_id($trapId),'large');
											}
											echo '<div id="' . esc_attr(byrSlugMaker($trapName)) . '" class="step1-section-anchor"></div>';
											echo '<div class="step1 by-step" data-name="'.$trapName.'">';
												echo '<div class="st1-cow">';
													echo '<div class="st1-c1">';
														echo (!empty($trapImage))? '<div class="step1-img" style="background-image: url(\''.$trapImage.'\');"></div>' : '';
													echo '</div>';
													echo '<div class="st1-c2">';
														echo (!empty($trapName))? '<span class="step1-title">'.$trapName.'</span>' : '';
														echo '<div class="step1-details by-info-trig"  data-content-id="desc-'.byrSlugMaker($trapName).'">Details</div>';
														echo '<div class="by-info-content" id="desc-'.byrSlugMaker($trapName).'">'.$trapDescription.'</div>';
													echo '</div>';
												echo '</div>';
												echo '<div class="step1-panel step-panel">';
													if(have_rows('bullet_traps',$trapId)):
														echo '<div class="step2-wrap" data-local-group="trap" data-section-name="'.$trapName.'">';
														while(have_rows('bullet_traps',$trapId)):
															the_row();
															$step2Name = get_sub_field('name');
															$step2Layout = get_sub_field('steplayout');
															$step2Description = get_sub_field('description');
															$step2Image = get_sub_field('image');
															?>
															<div class="step2" data-name="<?=$step2Name ?>">
																<?=(!empty($step2Image))? '<div class="tp-step2-img" style="background-image: url(\''.$step2Image.'\');"></div>' : '' ?>
																<?=(!empty($step2Name))? '<span class="step2-title">'.$step2Name.'</span>' : '' ?>
																<?php if (!empty($step2Description)) {
												        		    $descId = byrSlugMaker($step2Name);
																	?>
																	<div class="step2"  data-name="<?=$step2Name ?>">
																		<?=(!empty($step2Description))? '<span class="step2-desc">'.$step2Description.'</span>' : '' ?>
																	</div>
																	<?php
												        		}?>
																<div class="step2-panel step-panel tp-step2-panel">
																	<?php
																		$subStepTitle = get_sub_field('sub_step_title');
																		if($subStepTitle){
																			echo '<div class="tp-steptitle">'.$subStepTitle.'</div>';
																		}
																	?>
																	<?php
																		if(get_sub_field('sub_step')):
																			$stepOptions = get_sub_field('sub_step');
																			$stepOptionsCount = count($stepOptions);
																			$stepOptionsLayout = get_sub_field('layout');
																			$multiselect = get_sub_field('multiselect');
																	?>
																		<div class="by-s-options layout-<?=$stepOptionsLayout?> option-count-<?=$stepOptionsCount?>"  data-section-name="<?=$step2Name ?>" data-group-name="trap"  data-multiselect="<?=$multiselect ?>">
																			<?php
																			while(have_rows('sub_step')):
																				the_row();
																				if(get_sub_field('name')):
																					$optionName = get_sub_field('name');
																					$optionDescription = get_sub_field('description');
																					$optionImage = get_sub_field('image');
																					echo '<div class="by-s-option"  data-name="'.$optionName.'">';
																						$optionImageURL = '';
																						if(!empty($optionImage)):
																							$optionImageURL = $optionImage['sizes']['large'];
																							echo '<div class="by-s-option-image" style="background-image:url(\''.$optionImageURL.'\');" ></div>';
																						endif;
																						if(!empty($optionName)):
																							echo '<div class="by-s-option-name">'.$optionName.'</div>';
																						endif;
																						if($optionDescription!==''):
																							echo '<div class="step1-details by-info-trig"  data-content-id="desc-'.byrSlugMaker($optionName).'">Details</div>';
																							echo '<div class="by-info-content" id="desc-'.byrSlugMaker($optionName).'">'.$optionDescription.'</div>';
																						endif;
																					echo '</div>';
																				endif;
																			endwhile;
																			?>
																		</div>
																	<?php
																		endif;
																	?>
																</div>
															</div>
															<?php
														endwhile;
														echo '</div>';
													endif;
												echo '</div>';
											echo '</div>';
										endforeach;
									echo '</div>';
								echo '</div>';
							endif;



						/**************************** Range Configurations ****************************/
							$safetys = get_posts([
								'post_type'   => 'byr-safety',
								'post_status' => 'publish',
								'numberposts' => -1,
							]);
							if (!empty($safetys) && count($safetys) > 0):
								echo '<div class="stall-panel">';
								echo '<div class="by-s-head">';
								echo '<div class="by-s-head1">Range Configurations</div>';
								if (get_field('safety_description', 'option')):
									echo '<div class="by-s-head2 by-info-trig"  data-content-id="descript-safety">Info</div>';
									echo '<div class="by-info-content" id="descript-safety">' . get_field('safety_description', 'option') . '</div>';
								endif;
								echo '</div>';
								echo '<div class="step1-wrap"  data-section-name="safety" data-multiselect="1">';
								foreach ($safetys as $safety):
									$safetyId = $safety->ID;
									$safetyName = $safety->post_title;
									$safetyDescription = $safety->post_content;
									$safetyImage = '';
									if (has_post_thumbnail($safetyId)) {
										$safetyImage = wp_get_attachment_url(get_post_thumbnail_id($safetyId), 'large');
									}
									echo '<div id="' . esc_attr(byrSlugMaker($safetyName)) . '" class="step1-section-anchor"></div>';
									echo '<div class="step1 by-step"  data-name="' . $safetyName . '">';
									echo '<div class="st1-cow">';
									echo '<div class="st1-c1">';
									echo (!empty($safetyImage)) ? '<div class="step1-img" style="background-image: url(\'' . $safetyImage . '\');"></div>' : '';
									echo '</div>';
									echo '<div class="st1-c2">';
									echo (!empty($safetyName)) ? '<span class="step1-title">' . $safetyName . '</span>' : '';
									echo '<div class="step1-details by-info-trig"  data-content-id="desc-' . byrSlugMaker($safetyName) . '">Details</div>';
									echo '<div class="by-info-content" id="desc-' . byrSlugMaker($safetyName) . '">' . $safetyDescription . '</div>';
									echo '</div>';
									echo '</div>';
									echo '<div class="step1-panel step-panel">';
									if (have_rows('safety-steps', $safetyId)):
										echo '<div class="step2-wrap" data-local-group="safety" data-section-name="' . $safetyName . '">';
										while (have_rows('safety-steps', $safetyId)):
											the_row();
											$step2Name = get_sub_field('name');
											$step2Description = get_sub_field('description');
											$step2Image = get_sub_field('image');
											?>
											<div class="step2" data-name="<?= htmlspecialchars($step2Name) ?>">
												<?= (!empty($step2Image)) ? '<div class="tg-step2-img" style="background-image: url(\'' . esc_url($step2Image) . '\');"></div>' : '' ?>
												<?= (!empty($step2Name)) ? '<span class="step2-title">' . htmlspecialchars($step2Name) . '</span>' : '' ?>
												<?php if (!empty($step2Description)): ?>
													<div class="step2-desc-wrapper">
														<span class="step2-desc"><?= $step2Description ?></span>
													</div>
												<?php endif; ?>
												<div class="step2-panel step-panel tg-step2-panel">
													<?php
													$subStepTitle = get_sub_field('sub_step_title');
													if ($subStepTitle) {
														echo '<div class="tg-steptitle">' . htmlspecialchars($subStepTitle) . '</div>';
													}
													if (get_sub_field('sub_step')):
														$stepOptions = get_sub_field('sub_step');
														$stepOptionsCount = count($stepOptions);
														$stepOptionsLayout = get_sub_field('layout');
														$multiselect = get_sub_field('multiselect');
														?>
														<div class="by-s-options layout-<?= htmlspecialchars($stepOptionsLayout) ?> option-count-<?= $stepOptionsCount ?>" data-section-name="<?= htmlspecialchars($step2Name) ?>" data-group-name="safety" data-multiselect="<?= htmlspecialchars($multiselect) ?>">
															<?php
															while (have_rows('sub_step')):
																the_row();
																if (get_sub_field('name')):
																	$optionName = get_sub_field('name');
																	$optionDescription = get_sub_field('description');
																	$optionImage = get_sub_field('image');
																	$optionImageURL = !empty($optionImage) ? $optionImage['sizes']['large'] : '';
																	echo '<div class="by-s-option"  data-name="' . htmlspecialchars($optionName) . '">';
																	if (!empty($optionImageURL)) {
																		echo '<div class="by-s-option-image" style="background-image:url(\'' . esc_url($optionImageURL) . '\');"></div>';
																	}
																	if (!empty($optionName)) {
																		echo '<div class="by-s-option-name">' . htmlspecialchars($optionName) . '</div>';
																	}
																	if ($optionDescription !== '') {
																		$descOptId = byrSlugMaker($optionName);
																		echo '<div class="step1-details by-info-trig" data-content-id="' . $descOptId . '">Details</div>';
																		echo '<div class="by-info-content" id="' . $descOptId . '">' . $optionDescription . '</div>';
																	}
																	echo '</div>';
																endif;
															endwhile;
															?>
														</div>
													<?php endif; ?>
												</div>
											</div>
											<?php
										endwhile;
										echo '</div>';
									endif;
									echo '</div>';
									echo '</div>';
								endforeach;
								echo '</div>';
								echo '</div>';
							endif;

							/**************************** Range Facility ****************************/
							$facilities = get_posts([
								'post_type'   => 'byr-range-facility',
								'post_status' => 'publish',
								'numberposts' => -1,
							]);
							if(!empty($facilities) && count($facilities)>0):
								echo '<div class="stall-panel">';
									echo '<div class="by-s-head">';
										echo '<div class="by-s-head1">Range Facility</div>';
										if(get_field('facility_description','option')):
											echo '<div class="by-s-head2 by-info-trig"  data-content-id="descript-facility">Info</div>';
											echo '<div class="by-info-content" id="descript-facility">'.get_field('facility_description','option').'</div>';
										endif;
									echo '</div>';
									echo '<div class="step1-wrap" data-section-name="facility"  data-multiselect="1">';
										foreach ($facilities as $facility):
											$facilityId = $facility->ID;
											$facilityName = $facility->post_title;
											$facilityDescription = $facility->post_content;
											$facilityImage = '';
											if(has_post_thumbnail($facilityId)){
												$facilityImage = wp_get_attachment_url(get_post_thumbnail_id($facilityId),'large');
											}
											echo '<div id="' . esc_attr(byrSlugMaker($facilityName)) . '" class="step1-section-anchor"></div>';
											echo '<div class="step1 by-step" data-name="'.$facilityName.'">';
												echo '<div class="st1-cow">';
													echo '<div class="st1-c1">';
														echo (!empty($facilityImage))? '<div class="step1-img" style="background-image: url(\''.$facilityImage.'\');"></div>' : '';
													echo '</div>';
													echo '<div class="st1-c2">';
														echo (!empty($facilityName))? '<span class="step1-title">'.$facilityName.'</span>' : '';
														echo '<div class="step1-details by-info-trig"  data-content-id="desc-'.byrSlugMaker($facilityName).'">Details</div>';
														echo '<div class="by-info-content" id="desc-'.byrSlugMaker($facilityName).'">'.$facilityDescription.'</div>';
													echo '</div>';
												echo '</div>';
												echo '<div class="step1-panel step-panel">';
													$facilityOptions = get_field('facility-steps',$facilityId);
													if(have_rows('facility-steps',$facilityId)):
														echo '<div class="step2-wrap" data-local-group="facility" data-section-name="'.$facilityName.'">';
														while(have_rows('facility-steps',$facilityId)):
															the_row();
															$step2Name = get_sub_field('name');
															$step2Layout = get_sub_field('steplayout');
															$step2Description = get_sub_field('description');
															$step2Image = get_sub_field('image');
															?>
															<div class="step2" data-name="<?=$step2Name ?>">
																<?=(!empty($step2Image))? '<div class="tp-step2-img" style="background-image: url(\''.$step2Image.'\');"></div>' : '' ?>
																<?=(!empty($step2Name))? '<span class="step2-title" style="padding-top: 20px; padding-bottom: 20px;">'.$step2Name.'</span>' : '' ?>
																<?php if (!empty($step2Description)) {
												        		    $descId = byrSlugMaker($step2Name);
																	?>
																	<div class="step2"  data-name="<?=$step2Name ?>">
																		<?=(!empty($step2Description))? '<span class="step2-desc">'.$step2Description.'</span>' : '' ?>
																	</div>
																	<?php
												        		}?>
																<div class="step2-panel step-panel tp-step2-panel">
																	<?php
																		$subStepTitle = get_sub_field('sub_step_title');
																		if($subStepTitle){
																			echo '<div class="tp-steptitle">'.$subStepTitle.'</div>';
																		}
																	?>
																	<?php
																		if(get_sub_field('sub_step')):
																			$stepOptions = get_sub_field('sub_step');
																			$stepOptionsCount = count($stepOptions);
																			$stepOptionsLayout = get_sub_field('layout');
																			$multiselect = get_sub_field('multiselect');
																	?>
																		<div class="by-s-options layout-<?=$stepOptionsLayout?> option-count-<?=$stepOptionsCount?>"  data-section-name="<?=$step2Name ?>" data-group-name="facility" data-multiselect="<?=$multiselect ?>">
																			<?php
																			while(have_rows('sub_step')):
																				the_row();
																				if(get_sub_field('name')):
																					$optionName = get_sub_field('name');
																					$optionDescription = get_sub_field('description');
																					$optionImage = get_sub_field('image');
																					echo '<div class="by-s-option"  data-name="'.$optionName.'">';
																						$optionImageURL = '';
																						if(!empty($optionImage)):
																							$optionImageURL = $optionImage['sizes']['large'];
																							echo '<div class="by-s-option-image" style="background-image:url(\''.$optionImageURL.'\');" ></div>';
																						endif;
																							if (!empty($optionName)) {
																								echo '<div class="by-s-option-name">' . $optionName . '</div>';
																							}
																						
																							if ($optionDescription !== '') {
																								$descOptId = byrSlugMaker($optionName);
																								echo '<div class="step1-details by-info-trig" data-content-id="' . $descOptId . '">Details</div>';
																								echo '<div class="by-info-content" id="' . $descOptId . '">' . $optionDescription . '</div>';
																							}
																					echo '</div>';
																				endif;
																			endwhile;
																			?>
																		</div>
																	<?php
																		endif;
																	?>
																</div>
															</div>
															<?php
														endwhile;
														echo '</div>';
													endif;
												echo '</div>';
											echo '</div>';
										endforeach;
									echo '</div>';
								echo '</div>';
							endif;

						?>
					</div>
				</div>
	   		</div>
		</div>
	</div>
</main>

	<?php
endwhile;

get_footer();