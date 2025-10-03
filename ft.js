var byrMap = {};
var stickyOffset = null;


jQuery(document).ready(function ($) {
    initSalesMap();
    initBYR();

function initBYR() {
	if ($(".byr").length) {
		restoreMap();

		/************************ MOBILE SUMMARY ************************/
		$(".mob-bar-r").click(function () {
			$(".byr-sum").toggleClass("mob-active");
		});
		$(".mob-sum-close").click(function () {
			$(".byr-sum").removeClass("mob-active");
		});

		/************************ STICKY SIDEBAR ************************/

		var sumWrap = $(".sum-wrap");
		var stickyOffset = null;

		if (sumWrap.length) {
			stickyOffset = sumWrap.offset().top;
		}

		$(window).on("scroll", function () {
			if (stickyOffset !== null && $(window).width() >= 1000) {
				var scrollTop = $(window).scrollTop();

				if (scrollTop >= stickyOffset && scrollTop > 740) {
					var elementWidth = sumWrap.outerWidth();
					sumWrap.css("width", elementWidth + "px").addClass("sticky");
				} else {
					sumWrap
						.removeClass("sticky abs")
						.css({ width: "", top: "" });
				}

				var footerTop = $("footer").offset().top;
				var sumWrapHeight = sumWrap.outerHeight();
				var sumWrapBottom = sumWrap.offset().top + sumWrapHeight;

				if (sumWrap.hasClass("sticky") && sumWrapBottom >= footerTop) {
					var topPos = footerTop - sumWrapHeight - 200;
					sumWrap
						.removeClass("sticky")
						.addClass("abs")
						.css("top", topPos + "px");
				} else if (
					sumWrap.hasClass("abs") &&
					scrollTop + 200 < footerTop - sumWrapHeight
				) {
					sumWrap.removeClass("abs").addClass("sticky").css("top", "");
				} else if (
					!sumWrap.hasClass("sticky") &&
					!sumWrap.hasClass("abs")
				) {
					sumWrap.css("top", "");
				}
			} else {
				sumWrap.removeClass("sticky abs").css({ width: "", top: "" });
			}
		});

		/************************ RENDER MAP ************************/

		function renderMap(oldMap) {
			function clickByStepAndProcessChildren(
				byStepElement,
				callback,
				recursiveData,
				groupName
			) {
				if (!byStepElement.length) {
					return;
				}

				const nextPanel = byStepElement.next(".step-panel");

				if (!byStepElement.hasClass("by-selected")) {
					byStepElement.click();
				}

				if (nextPanel.length && !nextPanel.is(":visible")) {
					nextPanel.stop(true, true).slideDown(200, function () {
						if (callback) {
							callback(recursiveData, groupName);
						}
					});
				} else {
					if (callback) {
						callback(recursiveData, groupName);
					}
				}
			}

			if (oldMap.industry) {
				$('.by-industry[data-name="' + oldMap.industry + '"]').click();
			}
			if (oldMap.indooroutdoor) {
				$(
					'.by-s-options[data-section-name="indooroutdoor"] .by-s-option[data-name="' +
						oldMap.indooroutdoor +
						'"]'
				).click();
			}
			if (oldMap.size) {
				$(
					'.by-s-options[data-section-name="size"] .by-s-option[data-name="' +
						oldMap.size +
						'"]'
				).click();
			}

			const groupedSections = [
				"option",
				"stall",
				"management",
				"target",
				"house",
				"trap",
				"safety",
				"facility",
			];

			groupedSections.forEach((groupName) => {
				const groupValue = oldMap[groupName];

				if (typeof groupValue === "object" && groupValue !== null) {
					const filteredGroupValue = Object.fromEntries(
						Object.entries(groupValue).filter(
							([key, value]) => key && key !== "null"
						)
					);

					for (const step1Name in filteredGroupValue) {
						const step1Element = $(
							`.step1-wrap[data-section-name="${groupName}"] .by-step[data-name="${step1Name}"]`
						);

						if (step1Element.length) {
							const boundStep1Element = step1Element;

							const callback = (subOptionsData, currentGroup) => {
								for (const subSectionKey in subOptionsData) {
									const subSelectionValue =
										subOptionsData[subSectionKey];

									const bysOptionsContainer = boundStep1Element
										.next(".step-panel")
										.find(
											`.by-s-options[data-section-name="${subSectionKey}"][data-group-name="${currentGroup}"]`
										);

									if (bysOptionsContainer.length) {
										if (Array.isArray(subSelectionValue)) {
											subSelectionValue.forEach((item) => {
												const elementToClick =
													bysOptionsContainer.find(
														`[data-name="${item}"]`
													);
												if (
													elementToClick.length &&
													!elementToClick.hasClass(
														"by-selected"
													)
												) {
													elementToClick.click();
												}
											});
										} else {
											const elementToClick =
												bysOptionsContainer.find(
													`[data-name="${subSelectionValue}"]`
												);
											if (
												elementToClick.length &&
												!elementToClick.hasClass(
													"by-selected"
												)
											) {
												elementToClick.click();
											}
										}
									} else {
										console.warn(
											`Could not find by-s-options container for subSectionKey: ${subSectionKey} within ${step1Name}'s panel for group ${currentGroup}.`
										);
									}
								}
							};

							clickByStepAndProcessChildren(
								step1Element,
								callback,
								groupValue[step1Name],
								groupName
							);
						} else {
							console.warn(
								`Could not find step1 element for: ${step1Name} in group ${groupName}`
							);
						}
					}
				}
			});
			updateSummary();
		}
		
		/************************ APPLY VISUAL STATE ************************/
		function applyVisualState() {
		    $('.by-selected').removeClass('by-selected').find('.close-step-panel').remove();
		
		    for (const sectionName in byrMap) {
		        const sectionValue = byrMap[sectionName];
			
		        if (['industry', 'size', 'indooroutdoor'].includes(sectionName)) {
		            if (sectionValue) {
		                const element = $(`.by-${sectionName}[data-name="${sectionValue}"], .by-s-option[data-name="${sectionValue}"]`);
		                if (element.length) {
		                    element.addClass('by-selected');
		                    if (!element.find('.close-step-panel').length) {
		                        element.append('<span class="close-step-panel material-symbols-outlined">close</span>');
		                    }
		                }
		            }
		        }
			
		        else if (typeof sectionValue === 'object' && sectionValue !== null) {
		            for (const step1Name in sectionValue) {
		                const step1Element = $(`.step1-wrap[data-section-name="${sectionName}"] .by-step[data-name="${step1Name}"]`);
		                if (step1Element.length) {
		                    step1Element.addClass('by-selected');
		                    if (!step1Element.find('.close-step-panel').length) {
		                        step1Element.append('<span class="close-step-panel material-symbols-outlined">close</span>');
		                    }
						
		                    const stepPanel = step1Element.next('.step-panel');
		                    if (stepPanel.length) {
		                        stepPanel.show();
		                    }
		                }
					
		                const step1Data = sectionValue[step1Name];
		                if (typeof step1Data === 'object' && step1Data !== null) {
		                    for (const subSectionName in step1Data) {
		                        const subOptions = step1Data[subSectionName];
							
		                        if (Array.isArray(subOptions)) {
		                            subOptions.forEach(optionName => {
		                                const optionElement = $(`.by-s-options[data-section-name="${subSectionName}"][data-group-name="${sectionName}"] .by-s-option[data-name="${optionName}"]`);
		                                if (optionElement.length) {
		                                    optionElement.addClass('by-selected');
		                                    if (!optionElement.find('.close-step-panel').length) {
		                                        optionElement.append('<span class="close-step-panel material-symbols-outlined">close</span>');
		                                    }
		                                }
		                            });
		                        } else if (typeof subOptions === 'string') {
		                            const optionElement = $(`.by-s-options[data-section-name="${subSectionName}"][data-group-name="${sectionName}"] .by-s-option[data-name="${subOptions}"]`);
		                            if (optionElement.length) {
		                                optionElement.addClass('by-selected');
		                                if (!optionElement.find('.close-step-panel').length) {
		                                    optionElement.append('<span class="close-step-panel material-symbols-outlined">close</span>');
		                                }
		                            }
		                        }
		                    }
		                }
		            }
		        }
		    }
		}

		/************************ RESTORE MAP ************************/
		function restoreMap() {
			if (
				localStorage.getItem("byrMap") !== null &&
				localStorage.getItem("byrMap") !== "{}"
			) {
				$(function () {
					$('<a name="top"/>').insertBefore(
						$("body").children().eq(0)
					);
					window.location.hash = "top";
				});

				$(".byr-pop").addClass("active");

				$(".byrp-st").click(function () {
					localStorage.removeItem("byrMap");
					$(".byr-pop").removeClass("active");
					byrMap = {};
					updateSummary();
					window.scrollTo(0, 0);
				});

				$(".byrp-ct").click(function () {
					var oldMap = JSON.parse(localStorage.getItem("byrMap"));
					console.log("Old Map Log", oldMap);
					for (const groupKey in oldMap) {
						if (
							typeof oldMap[groupKey] === "object" &&
							oldMap[groupKey] !== null
						) {
							if (oldMap[groupKey].null !== undefined) {
								delete oldMap[groupKey].null;
							}
							if (
								typeof oldMap[groupKey] === "object" &&
								oldMap[groupKey].null !== undefined &&
								oldMap[groupKey].null !== null
							) {
								if (typeof oldMap[groupKey].null === "object") {
									for (const subKey in oldMap[groupKey]
										.null) {
										if (
											oldMap[groupKey].null.hasOwnProperty(
												subKey
											)
										) {
											delete oldMap[groupKey].null[subKey];
										}
									}
								}
								delete oldMap[groupKey].null;
							}
						}
					}

					byrMap = oldMap;
					renderMap(oldMap);
					    setTimeout(() => {
    					    applyVisualState();
    					}, 500);
					$(".byr-pop").removeClass("active");
				});

				$(".byr-close").click(function () {
					var oldMap = JSON.parse(localStorage.getItem("byrMap"));
					for (const groupKey in oldMap) {
						if (
							typeof oldMap[groupKey] === "object" &&
							oldMap[groupKey] !== null
						) {
							if (oldMap[groupKey].null !== undefined) {
								delete oldMap[groupKey].null;
							}
							if (
								typeof oldMap[groupKey] === "object" &&
								oldMap[groupKey].null !== undefined &&
								oldMap[groupKey].null !== null
							) {
								if (typeof oldMap[groupKey].null === "object") {
									for (const subKey in oldMap[groupKey]
										.null) {
										if (
											oldMap[groupKey].null.hasOwnProperty(
												subKey
											)
										) {
											delete oldMap[groupKey].null[subKey];
										}
									}
								}
								delete oldMap[groupKey].null;
							}
						}
					}

					byrMap = oldMap;
					renderMap(oldMap);
					    setTimeout(() => {
    					    applyVisualState();
    					}, 500);
					$(".byr-pop").removeClass("active");
				});
			}
		}

		/************************ STORE MAP ************************/
		function storeMap() {
			for (const groupKey in byrMap) {
				if (
					typeof byrMap[groupKey] === "object" &&
					byrMap[groupKey] !== null
				) {
					if (byrMap[groupKey].null !== undefined) {
						delete byrMap[groupKey].null;
					}
				}
			}

			var jsonMap = JSON.stringify(byrMap);
			localStorage.setItem("byrMap", jsonMap);
			$(".byr-details").text(jsonMap);
			console.log("byrMap Stored jsonMap:", jsonMap);
		}

		/************************ UPDATE SUMMARY ************************/
		function updateSummary() {
			$(".sum-tri-industry").html(byrMap.industry || "");
			$(".sum-tri-size").html(byrMap.size || "").toggle(!!byrMap.size);
			$(".sum-tri-indooroutdoor")
				.html(byrMap.indooroutdoor || "")
				.toggle(!!byrMap.indooroutdoor);

			if (byrMap.stall && Object.keys(byrMap.stall).length > 0) {
				const filteredStallEntries = Object.entries(byrMap.stall).filter(
					([key, value]) => key !== "null" && key !== null
				);
				if (filteredStallEntries.length > 0) {
					const stallMainSelectionName = filteredStallEntries[0][0];
					$(".sum-stall").show().html(stallMainSelectionName || "");
					$(".mob-bt2").html(stallMainSelectionName || "");

					const selectedStallElement = $(
						`.step1-wrap[data-section-name="stall"] .by-step[data-name="${stallMainSelectionName}"]`
					);
					if (selectedStallElement.length) {
						const img = selectedStallElement.find(".step1-img");
						let imgAddress = img.css("background-image");
						if (imgAddress && imgAddress !== "none") {
							imgAddress = imgAddress.replace(
								/url\(['"]?(.*?)['"]?\)/,
								"$1"
							);
							$(".sum-stall-img")
								.show()
								.css(
									"background-image",
									`url("${imgAddress}")`
								);
						} else {
							$(".sum-stall-img")
								.hide()
								.css("background-image", "");
						}
					} else {
						$(".sum-stall-img").hide().css("background-image", "");
					}
				} else {
					$(".sum-stall").hide().html("");
					$(".mob-bt2").html("");
					$(".sum-stall-img").hide().css("background-image", "");
				}
			} else {
				$(".sum-stall").hide().html("");
				$(".mob-bt2").html("");
				$(".sum-stall-img").hide().css("background-image", "");
			}

			$(
				".sum-group-stall, .sum-group-management, .sum-group-target, .sum-group-trap, .sum-group-safety, .sum-group-option, .sum-group-facility, .sum-group-house"
			)
				.html("")
				.parent(".sum-sec-w")
				.hide();

			const groupedSections = [
				"stall",
				"management",
				"target",
				"trap",
				"safety",
				"option",
				"facility",
				"house",
			];

			for (const group of groupedSections) {
				if (byrMap[group] && Object.keys(byrMap[group]).length > 0) {
					$(`.sum-group-${group}`).parent(".sum-sec-w").show();

					let html = '<div class="opt-w">';
					const groupObj = byrMap[group];

					const sortedStep1Names = Object.keys(groupObj)
						.filter((key) => key !== "null" && key !== null)
						.sort();

					for (const step1Name of sortedStep1Names) {
						const step1Content = groupObj[step1Name];

						if (step1Name && typeof step1Name === "string") {
							html += `<div class="opt-v group-header skip-opt-style">${step1Name}</div>`;
						}

						if (typeof step1Content === "string") {
							html += `<div class="opt-v indented">${step1Content}</div>`;
						} else if (Array.isArray(step1Content)) {
							step1Content.forEach((item) => {
								if (item) {
									html += `<div class="opt-v indented">${item}</div>`;
								}
							});
						} else if (
							typeof step1Content === "object" &&
							step1Content !== null
						) {
							if (Object.keys(step1Content).length > 0) {
								for (const subOptionSectionName in step1Content) {
									const value =
										step1Content[subOptionSectionName];

									if (Array.isArray(value)) {
										value.forEach((item) => {
											if (item) {
												html += `<div class="opt-v indented">${item}</div>`;
											}
										});
									} else if (typeof value === "string") {
										if (value) {
											html += `<div class="opt-v indented">${value}</div>`;
										}
									}
								}
							}
						}
					}
					html += "</div>";
					$(`.sum-group-${group}`).append(html);
				}
			}
		}

		// Summary open/close
		$(".soh-2").click(function () {
			var currentText = $(this).find("span").text();
			var newText = $(this).data("alttext");
			$(this).find("span").text(newText);
			$(this).data("alttext", currentText);
			$(this).toggleClass("active");
			$(".sum-options-content").toggleClass("active");
		});

		/************************ UPDATE MAP ************************/
		function updateMap(
			sectionName,
			selectionName,
			multiselect,
			group,
			deselectedItemName = null,
			isExplicitClose = false
		) {
			const isGroupedSection = [
				"stall",
				"target",
				"trap",
				"safety",
				"option",
				"management",
				"house",
				"facility",
			].includes(group);

			if (
				["industry", "size", "indooroutdoor"].includes(sectionName) &&
				!group
			) {
				if (deselectedItemName !== null) {
					delete byrMap[sectionName];
				} else {
					byrMap[sectionName] = selectionName;
				}
			} else if (isGroupedSection) {
				if (!byrMap[group]) {
					byrMap[group] = {};
				}

				let resolvedParentStep1Name = null;
				let resolvedSubOptionCategoryKey = null;

				const targetElement = deselectedItemName
					? $(`[data-name="${deselectedItemName}"]`)
					: $(`[data-name="${selectionName}"]`);

				const isTargetStep1 =
					targetElement.hasClass("by-step") &&
					targetElement.closest(
						`.step1-wrap[data-section-name="${group}"]`
					).length;
				const isTargetSubOption =
					targetElement.hasClass("by-s-option") &&
					targetElement.closest(
						`.by-s-options[data-group-name="${group}"]`
					).length;

				if (isTargetStep1) {
					resolvedParentStep1Name = deselectedItemName || selectionName;
					const groupWrapMultiselect = targetElement
						.closest(".step1-wrap")
						.data("multiselect");

					if (isExplicitClose) {
						const parentStep1Element = $(
							`[data-section-name="${group}"] .by-step[data-name="${resolvedParentStep1Name}"]`
						);
						delete byrMap[group][resolvedParentStep1Name];

						const commonParentContainer =
							parentStep1Element.closest(".by-group-section");

						if (commonParentContainer.length === 0) {
							console.error(
								"Could not find the common parent container for group:",
								group
							);
						}

						let stepPanel;
						if (commonParentContainer.length > 0) {
							stepPanel = parentStep1Element.next(
								".step1-panel.step-panel"
							);
							if (stepPanel.length === 0) {
								stepPanel = $(
									`[data-section-name="${group}"] .step1-panel.step-panel`
								);
							}
						} else {
							stepPanel = $(
								`div.step1-panel.step-panel:has(.by-s-options[data-group-name="${group}"])`
							);
						}

						console.log(
							"Step Panel found (attempting robustly):",
							stepPanel
						);

						if (stepPanel.length > 0) {
							const elementsToDeselect = stepPanel.find(
								".by-s-option.by-selected"
							);
							console.log(
								"Sub-options found for deselecting:",
								elementsToDeselect
							);

							elementsToDeselect
								.removeClass("by-selected")
								.find(".close-step-panel")
								.remove();

							parentStep1Element
								.removeClass("by-selected")
								.find(".close-step-panel")
								.remove();
						} else {
							console.warn(
								"FINAL: Could not find the step-panel for parent:",
								resolvedParentStep1Name,
								" in group:",
								group
							);
						}
					} else {
						if (groupWrapMultiselect != 1) {
							if (byrMap[group]) {
								for (const oldStep1Name in byrMap[group]) {
									if (
										oldStep1Name !== resolvedParentStep1Name
									) {
										$(
											`[data-section-name="${group}"] .by-step[data-name="${oldStep1Name}"]`
										)
											.removeClass("by-selected")
											.find(".close-step-panel")
											.remove();
										$(
											`[data-section-name="${group}"] .by-step[data-name="${oldStep1Name}"]`
										)
											.next(".step-panel")
											.slideUp(200);
										delete byrMap[group][oldStep1Name];
									}
								}
							}
						}
						if (!byrMap[group][resolvedParentStep1Name]) {
							byrMap[group][resolvedParentStep1Name] = {};
						}
					}
				} else if (isTargetSubOption) {
					resolvedSubOptionCategoryKey = sectionName;

					const owningStep1Element =
						targetElement.closest(".step1.by-step");
					if (owningStep1Element.length) {
						resolvedParentStep1Name =
							owningStep1Element.data("name");
					} else {
						if (
							byrMap[group] &&
							Object.keys(byrMap[group]).length === 1
						) {
							resolvedParentStep1Name = Object.keys(
								byrMap[group]
							)[0];
							console.warn(
								`Fallback: Resolved parent for sub-option click to the only existing parent: ${resolvedParentStep1Name}`
							);
						}
					}

					if (
						!resolvedParentStep1Name ||
						resolvedParentStep1Name === "null"
					) {
						console.error(
							"Error: resolvedParentStep1Name is null or invalid for sub-option click. Cannot update byrMap.",
							{
								sectionName,
								selectionName,
								group,
								deselectedItemName,
								targetElement: targetElement[0],
							}
						);
						return;
					}

					if (!byrMap[group][resolvedParentStep1Name]) {
						byrMap[group][resolvedParentStep1Name] = {};
					}

					const finalMultiselectStatus = multiselect == 1;

					if (finalMultiselectStatus) {
						if (
							!Array.isArray(
								byrMap[group][resolvedParentStep1Name][
									resolvedSubOptionCategoryKey
								]
							)
						) {
							byrMap[group][resolvedParentStep1Name][
								resolvedSubOptionCategoryKey
							] = [];
						}
						let existingSelections =
							byrMap[group][resolvedParentStep1Name][
								resolvedSubOptionCategoryKey
							];

						if (isExplicitClose) {
							byrMap[group][resolvedParentStep1Name][
								resolvedSubOptionCategoryKey
							] = existingSelections.filter(
								(item) => item !== deselectedItemName
							);
							if (
								byrMap[group][resolvedParentStep1Name][
									resolvedSubOptionCategoryKey
								].length === 0
							) {
								delete byrMap[group][resolvedParentStep1Name][
									resolvedSubOptionCategoryKey
								];
							}
						} else {
							if (!existingSelections.includes(selectionName)) {
								existingSelections.push(selectionName);
							}
						}
					} else {
						if (isExplicitClose) {
							delete byrMap[group][resolvedParentStep1Name][
								resolvedSubOptionCategoryKey
							];
						} else {
							byrMap[group][resolvedParentStep1Name][
								resolvedSubOptionCategoryKey
							] = selectionName;
						}
					}

					if (
						byrMap[group][resolvedParentStep1Name] &&
						Object.keys(byrMap[group][resolvedParentStep1Name])
							.length === 0 &&
						!isExplicitClose
					) {
						if (
							isExplicitClose &&
							Object.keys(byrMap[group][resolvedParentStep1Name])
								.length === 0
						) {
							delete byrMap[group][resolvedParentStep1Name];

							const parentStepElement = $(
								`[data-section-name="${group}"] .by-step[data-name="${resolvedParentStep1Name}"]`
							);
							parentStepElement
								.removeClass("by-selected")
								.find(".close-step-panel")
								.remove();
							parentStepElement.next(".step-panel").slideUp(200);
						}
					}
				}

				if (byrMap[group] && Object.keys(byrMap[group]).length === 0) {
					delete byrMap[group];
				}
			}

			console.log("Updated byrMap:", byrMap);
			storeMap();
			updateSummary();
		}

		$(".by-industry").click(function () {
			$(".by-industry").removeClass("by-selected");
			$(this).addClass("by-selected");
			updateMap("industry", $(this).data("name"), null, null);

			$(".by-range-options").show();
			$("html, body").animate(
				{
					scrollTop: $(".by-range-options").offset().top,
				},
				500
			);

			var sumWrap = $(".sum-wrap");
			stickyOffset = sumWrap.offset().top;
		});

		$(".by-s-option").click(function (e) {
			if ($(e.target).hasClass("close-step-panel")) {
				return;
			}
			e.stopPropagation();

			var parent = $(this).parent();
			var sectionName = parent.data("section-name");
			var groupName = parent.data("group-name");
			var multiselect = parent.data("multiselect");
			var selectionName = $(this).data("name");

			var isCurrentlySelected = $(this).hasClass("by-selected");

			if (multiselect == 1) {
				if (!isCurrentlySelected) {
					$(this)
						.addClass("by-selected")
						.append(
							'<span class="close-step-panel material-symbols-outlined">close</span>'
						);
					updateMap(
						sectionName,
						selectionName,
						multiselect,
						groupName,
						null,
						false
					);
				}
			} else {
				if (!isCurrentlySelected) {
					$(this)
						.siblings(".by-s-option")
						.each(function () {
							if ($(this).hasClass("by-selected")) {
								$(this)
									.removeClass("by-selected")
									.find(".close-step-panel")
									.remove();

								const oldSelectionName = $(this).data("name");
								updateMap(
									sectionName,
									null,
									multiselect,
									groupName,
									oldSelectionName,
									true
								);
							}
						});
					$(this)
						.addClass("by-selected")
						.append(
							'<span class="close-step-panel material-symbols-outlined">close</span>'
						);
					updateMap(
						sectionName,
						selectionName,
						multiselect,
						groupName,
						null,
						false
					);
				}
			}
		});

		function deselectOptionsWithinStep1(step1Element) {
			$(step1Element)
				.find(".by-s-option.by-selected")
				.each(function () {
					$(this).removeClass("by-selected");
					$(this).find(".close-step-panel").remove();
				});
		}

		$(".by-step").click(function (e) {
			if ($(e.target).hasClass("close-step-panel")) {
				return;
			}
			e.stopPropagation();

			const currentStep = $(this);
			const nextPanel = currentStep.next(".step-panel");
			const parentWrap = currentStep.closest(".step1-wrap, .step2-wrap");

			let sectionName = parentWrap.data("section-name");
			let selectionName = currentStep.data("name");
			let groupName =
				parentWrap.data("local-group") ||
				parentWrap.data("section-name");

			const multiselectWrap = parentWrap.data("multiselect") == 1;
			const isCurrentlySelected = currentStep.hasClass("by-selected");

			if (multiselectWrap) {
				if (!isCurrentlySelected) {
					currentStep.addClass("by-selected");
					if (!currentStep.find(".close-step-panel").length) {
						currentStep.append(
							'<span class="close-step-panel material-symbols-outlined">close</span>'
						);
					}
					nextPanel.stop(true, true).slideDown(200, () => {
						$("html, body").animate(
							{
								scrollTop: currentStep.offset().top - 100,
							},
							300
						);
					});
					updateMap(
						selectionName,
						selectionName,
						multiselectWrap,
						groupName,
						null,
						false
					);
				}
			} else {
				if (!isCurrentlySelected) {
					currentStep.siblings(".by-step").each(function () {
						const siblingStep = $(this);
						siblingStep
							.removeClass("by-selected")
							.find(".close-step-panel")
							.remove();
						deselectOptionsWithinStep1(siblingStep);
						siblingStep.next(".step-panel").slideUp(200);

						const oldStepName = siblingStep.data("name");
						updateMap(
							oldStepName,
							null,
							multiselectWrap,
							groupName,
							oldStepName,
							true
						);
					});

					currentStep.addClass("by-selected");
					if (!currentStep.find(".close-step-panel").length) {
						currentStep.append(
							'<span class="close-step-panel material-symbols-outlined">close</span>'
						);
					}
					nextPanel.stop(true, true).slideDown(200, () => {
						$("html, body").animate(
							{
								scrollTop: currentStep.offset().top - 100,
							},
							300
						);
					});
					updateMap(
						selectionName,
						selectionName,
						multiselectWrap,
						groupName,
						null,
						false
					);
				}
			}
		});

		$(document)
			.off("click", ".close-step-panel")
			.on("click", ".close-step-panel", function (e) {
				e.stopPropagation();

				const closeButton = $(this);
				const parentOptionOrStep = closeButton.closest(
					".by-s-option, .by-step"
				);

				if (parentOptionOrStep.hasClass("by-step")) {
					const step = parentOptionOrStep;
					const panel = step.next(".step-panel");
					const stepName = step.data("name");
					const parentWrap = step.closest(".step1-wrap, .step2-wrap");
					const groupName =
						parentWrap.data("local-group") ||
						parentWrap.data("section-name");
					const isStepMultiselect =
						parentWrap.data("multiselect") == 1;

					deselectOptionsWithinStep1(step);

					step.removeClass("by-selected");
					closeButton.remove();

					if (panel.is(":visible")) {
						panel.slideUp(200);
					}
					updateMap(
						stepName,
						null,
						isStepMultiselect ? 1 : 0,
						groupName,
						stepName,
						true
					);
				} else if (parentOptionOrStep.hasClass("by-s-option")) {
					const option = parentOptionOrStep;
					const optionName = option.data("name");
					const optionParentDiv = option.parent();
					const sectionName = optionParentDiv.data("section-name");
					const groupName = optionParentDiv.data("group-name");
					const multiselect = optionParentDiv.data("multiselect");

					option.removeClass("by-selected");
					closeButton.remove();

					updateMap(
						sectionName,
						null,
						multiselect,
						groupName,
						optionName,
						true
					);
				}
			});

		$(".step1-wrap[data-section-name*='stall'] .by-step").click(
			function () {
				var img = $(this).find(".step1-img");
				var imgAddress = $(img).css("background-image");
				if (imgAddress != "") {
					imgAddress = imgAddress
						.replace('url("', "")
						.replace('")', "");
					$(".sum-stall-img")
						.show()
						.css(
							"background-image",
							'url("' + imgAddress + '")'
						);
				} else {
					$(".sum-stall-img").hide().css("background-image", "");
				}
			}
		);

		$(".by-info-trig").click(function (e) {
			e.stopPropagation();
			var contentId = $(this).data("content-id");
			if (contentId && $("#" + contentId).length) {
				var content = $("#" + contentId).html();
				$(".by-info-panel .by-info-panel-cont").html(content);
				$(".by-info-panel").toggleClass("active");
			}
		});

		$(".by-info-panel-close").click(function () {
			$(".by-info-panel .by-info-panel-cont").html("");
			$(".by-info-panel").toggleClass("active");
		});
	}
}

    //******Sale & Service map**********/
    function initSalesMap() {
        if ($("#salesmap").length) {
            //Sale
            $(".mp-sl").hover(
                function (e) {
                    var region = $(this).data("region");
                    $('.mp-sl*[data-region*="' + region + '"]').addClass(
                        "hover-active"
                    );
                    $('.asc-sl*[data-region*="' + region + '"]').addClass(
                        "hover-active"
                    );
                    $("#map-tooltip-sl").html(region);
                    $("#map-tooltip-sl").addClass("hover-active");
                },
                function () {
                    var region = $(this).data("region");
                    $('.mp-sl*[data-region*="' + region + '"]').removeClass(
                        "hover-active"
                    );
                    $('.asc-sl*[data-region*="' + region + '"]').removeClass(
                        "hover-active"
                    );
                    $("#map-tooltip-sl").removeClass("hover-active");
                }
            );
            $(".mp-sl").on("tap click", function (e) {
                var region = $(this).data("region");
                $(".mp-sl").removeClass("click-active");
                $(".asc-sl.sales-associate").removeClass("click-active");
                $('.mp-sl*[data-region*="' + region + '"]').addClass("click-active");
                $('.asc-sl*[data-region*="' + region + region + '"]').addClass("click-active");
            });
            $(".mp-sl").mousemove(function (e) {
                $("#map-tooltip-sl").css("top", e.clientY + 10);
                $("#map-tooltip-sl").css("left", e.clientX + 10);
            });

            $(".mp-sv").hover(
                function (e) {
                    var region = $(this).data("region");
                    $('.mp-sv*[data-region*="' + region + '"]').addClass(
                        "hover-active"
                    );
                    $('.asc-sv*[data-region*="' + region + '"]').addClass(
                        "hover-active"
                    );
                    $("#map-tooltip-sv").html(region);
                    $("#map-tooltip-sv").addClass("hover-active");
                },
                function () {
                    var region = $(this).data("region");
                    $('.mp-sv*[data-region*="' + region + '"]').removeClass(
                        "hover-active"
                    );
                    $('.asc-sv*[data-region*="' + region + '"]').removeClass(
                        "hover-active"
                    );
                    $("#map-tooltip-sv").removeClass("hover-active");
                }
            );
            $(".mp-sv").on("tap click", function (e) {
                var region = $(this).data("region");
                $(".mp-sv").removeClass("click-active");
                $(".asc-sv.sales-associate").removeClass("click-active");
                $('.mp-sv*[data-region*="' + region + '"]').addClass("click-active");
                $('.asc-sv*[data-region*="' + region + '"]').addClass("click-active");
            });
            $(".mp-sv").mousemove(function (e) {
                $("#map-tooltip-sv").css("top", e.clientY + 10);
                $("#map-tooltip-sv").css("left", e.clientX + 10);
            });
        }
    }
});



document.addEventListener('DOMContentLoaded', function() {
    function generateSlugForID(name) {
        if (!name) return '';
        let slug = name.toLowerCase();
        slug = slug.replace(/[^a-z0-9\s-]/g, '');
        slug = slug.replace(/\s+/g, '-');
        slug = slug.replace(/-+/g, '-');
        slug = slug.replace(/^-+|-+$/g, '');
        if (/^\d/.test(slug)) {
            slug = 'section-' + slug;
        }
        return slug;
}



document.querySelectorAll(".by-step").forEach(function (stepElement) {
    stepElement.addEventListener("click", function (event) {
        if (event.target.classList.contains("close-step-panel")) {
            return;
        }

        const targetName = this.getAttribute("data-name");

        if (targetName && !this.classList.contains("by-selected")) {
            const anchorElement = document.getElementById(generateSlugForID(targetName));

            if (anchorElement) {
                const getNavOffset = () => {
                    const desktopNavHeight = 105;
                    const mobileNavHeight = 50;
                    return window.innerWidth >= 768 ? desktopNavHeight : mobileNavHeight;
                };

                const performScroll = (element, offset) => {
                    const elementPosition = element.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.scrollY - offset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: "smooth",
                    });
                };

                performScroll(anchorElement, getNavOffset());

                const observer = new MutationObserver((mutationsList, observer) => {
                    performScroll(anchorElement, getNavOffset());
                    observer.disconnect();
                });

                observer.observe(document.body, {
                    childList: true,
                    subtree: true,
                    attributes: true,
                    attributeFilter: ['style', 'class']
                });

            } else {
                console.warn("Target anchor element not found for ID:", generateSlugForID(targetName), "from data-name:", targetName);
            }
        }
    });
});



function generateSlugForID(text) {
    return text.toLowerCase().replace(/ /g, "-").replace(/[^\w-]+/g, "");
}
/*
window.addEventListener("load", function() {
  if (window.location.pathname === '/build-a-shooting-range/') {
    window.scrollTo(0, 0);
  }
});*/
window.addEventListener("load", function() {
  setTimeout(() => {
    if (window.location.pathname === '/build-a-shooting-range/' && !localStorage.getItem("scrollToSection")) {
      window.scrollTo({ top: 100, behavior: "smooth" });
    }
  }, 100);
});



});