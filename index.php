
<?php
require_once __DIR__ . '/logger.php';
log_access('index');
?>
<!DOCTYPE html>
<html lang="cs">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>IEDOS Vyhledávání spojení</title>
	<link rel="shortcut icon" href="icon.png" type="image/x-icon">
	<meta property="og:title" content="IDOST">
	<meta property="og:description" content="Idos bez trackovani, a pro IE11 a Windows Phone">
	<meta property="og:image" content="https://new.tobikcze.eu/tools/idost/icon.png">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="IDOST">
	<meta name="twitter:description" content="Idos bez trackovani, a pro IE11 a Windows Phone">
	<meta name="twitter:image" content="icon.png">
	
	<style>
		body {
			font-family: Arial, sans-serif;
			max-width: 800px;
			margin: 45px auto;
			padding: 20px;
		}
		.form-group {
			margin-bottom: 20px;
		}
		label {
			display: block;
			margin-bottom: 5px;
			font-weight: bold;
		}
		input[type="text"] {
			width: 100%;
			padding: 8px;
			font-size: 14px;
			box-sizing: border-box;
		}
		.suggestions {
			border: 1px solid #ccc;
			max-height: 200px;
			overflow-y: auto;
			display: none;
			position: absolute;
			background: white;
			width: calc(100% - 40px);
			max-width: 760px;
			z-index: 1000;
		}
		.suggestion-item {
			padding: 8px;
			cursor: pointer;
			border-bottom: 1px solid #eee;
		}
		.suggestion-item:hover {
			background-color: #f0f0f0;
		}
		.suggestion-text {
			font-weight: bold;
		}
		.suggestion-desc {
			font-size: 12px;
			color: #666;
		}
		button {
			padding: 10px 20px;
			font-size: 16px;
			cursor: pointer;
			background-color: #00a6ff;
			color: white;
			border: none;
			border-radius: 4px;
		}
		button:hover {
			background-color: #0056b3;
		}
		button:disabled {
			background-color: #ccc;
			cursor: not-allowed;
		}
		#result {
			margin-top: 30px;
			padding: 10px;
			background-color: #f5f5f5;
			border: 1px solid #ccc;
			font-size: 14px;
			overflow: auto;
		}
		.hidden {
			display: none;
		}
		#connectionsContainer {
			margin-bottom: 30px;
		}
		.connection-box {
			background: white;
			border: 1px solid #ddd;
			border-radius: 8px;
			margin-bottom: 15px;
			overflow: hidden;
			box-shadow: 0 2px 4px rgba(0,0,0,0.1);
		}
		.connection-header {
			background: linear-gradient(200deg, #14adff 0%, #0080ff 100%);
			color: white;
			padding: 15px;
			display: flex;
			justify-content: space-between;
			align-items: center;
		}
		.connection-times {
			font-size: 24px;
			font-weight: bold;
		}
		.connection-duration {
			font-size: 14px;
			opacity: 0.9;
		}
		.connection-body {
			padding: 15px;
		}
		.leg {
			margin-bottom: 15px;
			padding-bottom: 15px;
			border-bottom: 1px solid #eee;
		}
		.leg:last-child {
			border-bottom: none;
			margin-bottom: 0;
			padding-bottom: 0;
		}
		.ride-leg {
			display: flex;
			gap: 10px;
		}
		.ride-icon {
			width: 40px;
			height: 40px;
			display: flex;
			align-items: center;
			justify-content: center;
			border-radius: 4px;
			position: relative;
			overflow: hidden;
			background-color: #ffffff;
		}
		.ride-icon-img {
			width: 32px;
			height: 32px;
			display: block;
			object-fit: contain;
		}
		.ride-info {
			flex: 1;
		}
		.ride-line {
			display: flex;
			align-items: center;
			gap: 8px;
			margin-bottom: 5px;
		}
		.ride-line-number {
			font-weight: bold;
			font-size: 16px;
			color: #0056b3;
		}
		.delay-badge {
			display: inline-block;
			padding: 4px 8px;
			border-radius: 4px;
			font-size: 12px;
			margin-bottom: 8px;
		}
		.delay-none {
			background-color: #4caf50;
			color: white;
		}
		.delay-yellow {
			background-color: #ffc107;
			color: #333;
		}
		.delay-red {
			background-color: #f44336;
			color: white;
		}
		.ride-times {
			display: flex;
			flex-direction: column;
			gap: 6px;
			color: #666;
		}
		.ride-station {
			display: flex;
			align-items: baseline;
			gap: 11px;
		}
		.ride-station-time {
			font-weight: bold;
			color: #333;
			font-size: 15px;
		}
		.ride-station-name {
			font-size: 14px;
			color: #666;
		}
		.ride-station-platform {
			font-size: 14px;
			font-weight: bold;
			color: #2e7d32;
		}
		.walk-leg {
			padding: 6px 0;
			color: #666;
			font-size: 14px;
		}
		.walk-leg-content {
			display: flex;
			flex-direction: column;
			align-items: flex-start;
			gap: 4px;
			margin-left: 50px;
			margin-top: -16px;
		}
		.walk-dots {
			line-height: 6px;
			font-size: 10px;
			color: #999;
			letter-spacing: 1px;
		}
		.debug-json {
			margin-top: 30px;
			padding: 15px;
			background-color: #f5f5f5;
			border: 1px solid #ccc;
			border-radius: 4px;
			white-space: pre-wrap;
			word-wrap: break-word;
			font-family: monospace;
			font-size: 11px;
			max-height: 400px;
			overflow: auto;
			color: #666;
		}

		@media (max-width: 600px) {
			body {
				margin: 10px auto;
				padding: 8px;
			}
			#result {
				padding: 6px;
			}
			.connection-box {
				margin-bottom: 10px;
			}
		}
	</style>
</head>
<body>
	<h1>IEDOS Vyhledávání spojení</h1>
	
	<div class="form-group">
		<label for="start">Odkud:</label>
		<input type="text" id="start" placeholder="Začněte psát název stanice...">
		<div id="startSuggestions" class="suggestions"></div>
	</div>
	
	<div class="form-group">
		<label for="destination">Kam:</label>
		<input type="text" id="destination" placeholder="Začněte psát název stanice...">
		<div id="destinationSuggestions" class="suggestions"></div>
	</div>
	
	<button id="searchBtn" disabled>Vyhledat spojení</button>
	
	<div id="result" class="hidden">
		<div id="connectionsContainer"></div>
		<div id="debugJson" style="display: none"></div>
	</div>

	<script>
		(function() {
			var startInput = document.getElementById('start');
			var destinationInput = document.getElementById('destination');
			var startSuggestions = document.getElementById('startSuggestions');
			var destinationSuggestions = document.getElementById('destinationSuggestions');
			var searchBtn = document.getElementById('searchBtn');
			var result = document.getElementById('result');
			var connectionsContainer = document.getElementById('connectionsContainer');
			var debugDiv = document.getElementById('debugJson');
			
			var selectedStart = null;
			var selectedDestination = null;
			var searchTimeout = null;
			
			// Store last suggestions for each input
			var lastStartSuggestions = null;
			var lastDestinationSuggestions = null;
			
			// Icon mapping
			var iconMap = {
				'û': { name: 'Vlak', type: 'train', base: 'train', variants: true },
				'ü': { name: 'Tramvaj', type: 'tram', base: 'tram', variants: true },
				'÷': { name: 'Autobus', type: 'bus', base: 'bus', variants: true },
				'ê': { name: 'Metro', type: 'metro', base: 'metro', variants: false }
			};
			
			// JSONP callback counter
			var callbackCounter = 0;
			
			function createJSONPRequest(url, callback) {
				var callbackName = 'idosCallback' + (callbackCounter++);
				
				window[callbackName] = function(data) {
					callback(data);
					// Cleanup
					delete window[callbackName];
					var script = document.getElementById(callbackName);
					if (script && script.parentNode) {
						script.parentNode.removeChild(script);
					}
				};
				
				var script = document.createElement('script');
				script.id = callbackName;
				script.src = url.replace('jQuery351010033380559691019_1772112397669', callbackName);
				document.body.appendChild(script);
			}
			
			function searchStations(text, suggestionsDiv, onSelect) {
				if (text.length < 2) {
					suggestionsDiv.style.display = 'none';
					return;
				}
				
				var timestamp = new Date().getTime();
				var url = 'https://idos.cz/vlakyautobusymhdvse/Ajax/SearchTimetableObjects/?callback=jQuery351010033380559691019_1772112397669&count=18&prefixText=' + 
					encodeURIComponent(text) + 
					'&searchByPosition=true&onlyStation=false&line=&format=json&bindTtIndex=&date=&_=' + timestamp;
				
				var storeAs = suggestionsDiv === startSuggestions ? 'start' : 'destination';
				createJSONPRequest(url, function(data) {
					displaySuggestions(data, suggestionsDiv, onSelect, storeAs);
				});
			}
			
			function displaySuggestions(data, suggestionsDiv, onSelect, storeAs) {
				suggestionsDiv.innerHTML = '';
				
				if (!data || data.length === 0) {
					suggestionsDiv.style.display = 'none';
					return;
				}
				
				// Store the suggestions for later use
				if (storeAs === 'start') {
					lastStartSuggestions = { data: data, onSelect: onSelect };
				} else if (storeAs === 'destination') {
					lastDestinationSuggestions = { data: data, onSelect: onSelect };
				}
				
				for (var i = 0; i < data.length; i++) {
					var item = data[i];
					var div = document.createElement('div');
					div.className = 'suggestion-item';
					div.setAttribute('data-text', item.text);
					
					var textSpan = document.createElement('div');
					textSpan.className = 'suggestion-text';
					textSpan.textContent = item.text;
					
					var descSpan = document.createElement('div');
					descSpan.className = 'suggestion-desc';
					descSpan.textContent = item.description || '';
					
					div.appendChild(textSpan);
					div.appendChild(descSpan);
					
					// IE11 compatible event handler
					(function(itemData) {
						div.onclick = function() {
							onSelect(itemData);
							suggestionsDiv.style.display = 'none';
						};
					})(item);
					
					suggestionsDiv.appendChild(div);
				}
				
				suggestionsDiv.style.display = 'block';
			}
			
			function checkSearchButton() {
				searchBtn.disabled = !(selectedStart && selectedDestination);
			}

			function getText(root, selector) {
				if (!root) {
					return '';
				}
				var el = selector ? root.querySelector(selector) : root;
				if (!el) {
					return '';
				}
				return (el.textContent || '').replace(/\s+/g, ' ').trim();
			}

			function parseRouteFromTitle(titleText) {
				if (!titleText) {
					return { from: '', to: '' };
				}
				var start = titleText.indexOf('(');
				var end = titleText.lastIndexOf(')');
				if (start === -1 || end === -1 || end <= start) {
					return { from: '', to: '' };
				}
				var inside = titleText.substring(start + 1, end);
				var parts = inside.split('>>');
				if (parts.length < 2) {
					return { from: '', to: '' };
				}
				return {
					from: parts[0].replace(/\s+/g, ' ').trim(),
					to: parts[1].replace(/\s+/g, ' ').trim()
				};
			}

			function parseStationNode(liNode) {
				if (!liNode) {
					return { time: '', name: '', platform: '' };
				}
				var time = getText(liNode, 'p.time');
				var name = getText(liNode, 'p.station strong.name');
				var platform = getText(liNode, 'p.station .color-green');
				return {
					time: time,
					name: name,
					platform: platform
				};
			}

			function parseWalkMinutes(text) {
				if (!text) {
					return '';
				}
				var match = text.match(/(\d+)\s*min/);
				return match ? match[1] : '';
			}

			function parseRideSegment(segment) {
				var titleEl = segment.querySelector('.line-title h3');
				var lineName = getText(titleEl, 'span');
				var titleAttr = titleEl ? titleEl.getAttribute('title') : '';
				var route = parseRouteFromTitle(titleAttr);
				var operatorName = getText(segment, '.owner span');
				var delayText = getText(segment, '.delay-bubble');

				var stationItems = segment.querySelectorAll('ul.stations li.item');
				var firstStation = stationItems.length > 0 ? parseStationNode(stationItems[0]) : { time: '', name: '', platform: '' };
				var lastStation = stationItems.length > 1 ? parseStationNode(stationItems[stationItems.length - 1]) : { time: '', name: '', platform: '' };

				var iconEl = segment.querySelector('.wwwtt.tt-icon');
				var iconChar = iconEl ? getText(iconEl, null) : '';
				var iconColor = '';
				if (iconEl) {
					var style = iconEl.getAttribute('style') || '';
					var colorMatch = style.match(/color:\s*(#[0-9a-fA-F]{6}|#[0-9a-fA-F]{3}|rgb\(\s*\d+\s*,\s*\d+\s*,\s*\d+\s*\)|[a-z]+)/i);
					if (colorMatch) {
						iconColor = normalizeColor(colorMatch[1]);
					}
				}

				return {
					type: 'ride',
					line: lineName,
					icon: iconChar,
					iconColor: iconColor,
					operator: operatorName,
					from: route.from || firstStation.name,
					to: route.to || lastStation.name,
					departureTime: firstStation.time,
					arrivalTime: lastStation.time,
					departureStation: firstStation.name,
					arrivalStation: lastStation.name,
					departurePlatform: firstStation.platform,
					arrivalPlatform: lastStation.platform,
					delay: delayText
				};
			}

			function parseConnections(htmlText) {
				var parser = new DOMParser();
				var doc = parser.parseFromString(htmlText, 'text/html');

				var boxes = doc.querySelectorAll('.connection-list .box.connection, .box.connection');
				var connections = [];

				for (var i = 0; i < boxes.length; i++) {
					var box = boxes[i];
					var totalTime = getText(box, '.total strong');
					var delayText = getText(box, '.delay-bubble');

					var lineItems = box.querySelectorAll('.line-item');
					var legs = [];

					for (var j = 0; j < lineItems.length; j++) {
						var item = lineItems[j];
						var walkAdded = false;
						var segments = item.querySelectorAll('.outside-of-popup');
						for (var s = 0; s < segments.length; s++) {
							var segment = segments[s];
							var walkEl = segment.querySelector('.walk');
							if (walkEl) {
								var walkText = getText(walkEl, null);
								legs.push({
									type: 'walk',
									text: '🚶︎ ' + walkText,
									minutes: parseWalkMinutes(walkText)
								});
								walkAdded = true;
							}

							if (segment.querySelector('.line-title h3')) {
								legs.push(parseRideSegment(segment));
							}
						}

						if (!walkAdded) {
							var fallbackWalkText = getText(item, '.walk');
							if (fallbackWalkText) {
								var walkLeg = {
									type: 'walk',
									text: '🚶︎ ' + fallbackWalkText,
									minutes: parseWalkMinutes(fallbackWalkText)
								};
								var firstRideIndex = -1;
								var secondRideIndex = -1;
								for (var k = 0; k < legs.length; k++) {
									if (legs[k].type === 'ride') {
										if (firstRideIndex === -1) {
											firstRideIndex = k;
										} else {
											secondRideIndex = k;
											break;
										}
									}
								}
								if (firstRideIndex !== -1 && secondRideIndex !== -1) {
									legs.splice(secondRideIndex, 0, walkLeg);
								} else {
									legs.push(walkLeg);
								}
							}
						}
					}

					if (legs.length > 0) {
						connections.push({
							totalTime: totalTime,
							delay: delayText,
							legs: legs
						});
					}
				}

				return connections;
			}

			function getDelayBadge(delayText) {
				if (!delayText || delayText === '' || 
					delayText.indexOf('Odjezd bývá včas') !== -1 || 
					delayText.indexOf('Nepředpokládá se zpoždění') !== -1) {
					return { className: 'delay-none', text: 'Bez zpoždění' };
				}
				
				var match = delayText.match(/(\d+)\s*min/);
				if (match) {
					var minutes = parseInt(match[1], 10);
					if (minutes <= 4) {
						return { className: 'delay-none', text: delayText };
					} else if (minutes <= 15) {
						return { className: 'delay-yellow', text: delayText };
					} else {
						return { className: 'delay-red', text: delayText };
					}
				}
				
				return { className: 'delay-none', text: delayText };
			}

			function componentToHex(c) {
				var hex = c.toString(16);
				return hex.length === 1 ? '0' + hex : hex;
			}

			function rgbToHex(r, g, b) {
				return '#' + componentToHex(r) + componentToHex(g) + componentToHex(b);
			}

			function normalizeColor(value) {
				if (!value) {
					return '';
				}
				var v = value.toLowerCase().trim();
				var rgbMatch = v.match(/rgb\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)\s*\)/);
				if (rgbMatch) {
					return rgbToHex(parseInt(rgbMatch[1], 10), parseInt(rgbMatch[2], 10), parseInt(rgbMatch[3], 10));
				}
				return value;
			}

			function hexToRgb(hex) {
				if (!hex) {
					return null;
				}
				var h = hex.replace('#', '').trim();
				if (h.length === 3) {
					h = h[0] + h[0] + h[1] + h[1] + h[2] + h[2];
				}
				if (h.length !== 6) {
					return null;
				}
				return {
					r: parseInt(h.substr(0, 2), 16),
					g: parseInt(h.substr(2, 2), 16),
					b: parseInt(h.substr(4, 2), 16)
				};
			}

			function getNearestColorKey(hex) {
				var rgb = hexToRgb(hex);
				if (!rgb) {
					return '';
				}
				var targets = {
					r: { r: 255, g: 0, b: 0 },
					g: { r: 0, g: 255, b: 0 },
					b: { r: 0, g: 0, b: 255 },
					y: { r: 255, g: 255, b: 0 }
				};
				var bestKey = '';
				var bestDist = null;
				for (var key in targets) {
					if (targets.hasOwnProperty(key)) {
						var t = targets[key];
						var dr = rgb.r - t.r;
						var dg = rgb.g - t.g;
						var db = rgb.b - t.b;
						var dist = dr * dr + dg * dg + db * db;
						if (bestDist === null || dist < bestDist) {
							bestDist = dist;
							bestKey = key;
						}
					}
				}
				return bestKey;
			}

			function getIconFile(iconData, iconColor) {
				if (!iconData || !iconData.base) {
					return '';
				}
				if (iconData.variants === false) {
					return iconData.base + '.png';
				}
				var colorKey = getNearestColorKey(iconColor);
				if (!colorKey) {
					return iconData.base + '.png';
				}
				return iconData.base + '_' + colorKey + '.png';
			}

			function renderRideLeg(leg) {
				var iconData = iconMap[leg.icon] || { name: 'Spoj', type: 'bus', base: 'bus', variants: true };
				var delayInfo = getDelayBadge(leg.delay);
				var lineColor = leg.iconColor || '#0056b3';
				var iconFile = getIconFile(iconData, leg.iconColor);
				
				var html = '<div class="leg ride-leg">';
				html += '<div class="ride-icon">';
				if (iconFile) {
					html += '<img class="ride-icon-img" src="' + iconFile + '" alt="">';
				} else {
					html += '<span style="color: white; font-size: 28px; font-weight: bold;">' + leg.icon + '</span>';
				}
				html += '</div>';
				html += '<div class="ride-info">';
				html += '<div class="ride-line"><span class="ride-line-number" style="color: ' + lineColor + ';">' + leg.line + '</span></div>';
				
				if (leg.delay) {
					html += '<div class="delay-badge ' + delayInfo.className + '">' + delayInfo.text + '</div>';
				}
				
				html += '<div class="ride-times">';
				html += '<div class="ride-station">';
				html += '<span class="ride-station-time">' + leg.departureTime + '</span>';
				html += '<span class="ride-station-name">' + leg.departureStation + '</span>';
				if (leg.departurePlatform) {
					html += '<span class="ride-station-platform">' + leg.departurePlatform + '</span>';
				}
				html += '</div>';
				html += '<div class="ride-station">';
				html += '<span class="ride-station-time">' + leg.arrivalTime + '</span>';
				html += '<span class="ride-station-name">' + leg.arrivalStation + '</span>';
				if (leg.arrivalPlatform) {
					html += '<span class="ride-station-platform">' + leg.arrivalPlatform + '</span>';
				}
				html += '</div>';
				html += '</div>';
				html += '</div></div>';
				
				return html;
			}

			function renderWalkLeg(leg) {
				var html = '<div class="leg walk-leg">';
				html += '<div class="walk-leg-content">';
				html += '<div class="walk-dots">•<br>•<br>•</div>';
				html += '<div>' + leg.text + '</div>';
				html += '<div class="walk-dots">•<br>•<br>•</div>';
				html += '</div></div>';
				return html;
			}

			function renderConnection(connection) {
				var html = '<div class="connection-box">';
				html += '<div class="connection-header">';
				html += '<div><div class="connection-times">' + connection.legs[0].departureTime + '</div></div>';
				html += '<div style="text-align: right;"><div class="connection-duration">' + connection.totalTime + '</div></div>';
				html += '</div>';
				html += '<div class="connection-body">';
				
				for (var i = 0; i < connection.legs.length; i++) {
					var leg = connection.legs[i];
					if (leg.type === 'ride') {
						html += renderRideLeg(leg);
					} else if (leg.type === 'walk') {
						html += renderWalkLeg(leg);
					}
				}
				
				html += '</div></div>';
				return html;
			}

			function renderConnections(connections) {
				var html = '';
				
				for (var i = 0; i < connections.length; i++) {
					html += renderConnection(connections[i]);
				}
				
				connectionsContainer.innerHTML = html;
				debugDiv.innerHTML = '<strong>Debug JSON:</strong><pre>' + JSON.stringify(connections, null, 2) + '</pre>';
			}
			
			// Check if inputs are pre-filled (page refresh)
			function checkPrefilledInputs() {
				if (startInput.value && startInput.value.trim().length > 0) {
					selectedStart = startInput.value.trim();
				}
				if (destinationInput.value && destinationInput.value.trim().length > 0) {
					selectedDestination = destinationInput.value.trim();
				}
				checkSearchButton();
			}
			
			// Start input handlers
			startInput.onfocus = function() {
				if (lastStartSuggestions && lastStartSuggestions.data && lastStartSuggestions.data.length > 0) {
					displaySuggestions(lastStartSuggestions.data, startSuggestions, lastStartSuggestions.onSelect, 'start');
				}
			};
			
			startInput.oninput = function() {
				selectedStart = null;
				checkSearchButton();
				
				if (searchTimeout) {
					clearTimeout(searchTimeout);
				}
				
				var text = startInput.value;
				searchTimeout = setTimeout(function() {
					searchStations(text, startSuggestions, function(item) {
						startInput.value = item.text;
						selectedStart = item.text;
						checkSearchButton();
					});
				}, 300);
			};
			
			// Destination input handlers
			destinationInput.onfocus = function() {
				if (lastDestinationSuggestions && lastDestinationSuggestions.data && lastDestinationSuggestions.data.length > 0) {
					displaySuggestions(lastDestinationSuggestions.data, destinationSuggestions, lastDestinationSuggestions.onSelect, 'destination');
				}
			};
			
			destinationInput.oninput = function() {
				selectedDestination = null;
				checkSearchButton();
				
				if (searchTimeout) {
					clearTimeout(searchTimeout);
				}
				
				var text = destinationInput.value;
				searchTimeout = setTimeout(function() {
					searchStations(text, destinationSuggestions, function(item) {
						destinationInput.value = item.text;
						selectedDestination = item.text;
						checkSearchButton();
					});
				}, 300);
			};
			
			// Click outside to close suggestions
			document.onclick = function(e) {
				if (e.target !== startInput) {
					startSuggestions.style.display = 'none';
				}
				if (e.target !== destinationInput) {
					destinationSuggestions.style.display = 'none';
				}
			};
			
			// Initialize: check for pre-filled inputs on page load
			checkPrefilledInputs();
			
			// Search button handler
			searchBtn.onclick = function() {
				if (!selectedStart || !selectedDestination) {
					return;
				}
				
				var url = 'proxy.php?f=' + 
					encodeURIComponent(selectedStart) + 
					'&t=' + encodeURIComponent(selectedDestination);
				
				result.className = '';
				connectionsContainer.innerHTML = '<p style="padding: 20px; text-align: center; color: #999;">Načítání...</p>';
				debugDiv.innerHTML = '';
				
				// IE11 compatible AJAX
				var xhr = new XMLHttpRequest();
				xhr.onreadystatechange = function() {
					if (xhr.readyState === 4) {
						if (xhr.status === 200) {
							var parsed = parseConnections(xhr.responseText);
							if (parsed.length === 0) {
								connectionsContainer.innerHTML = '<p style="padding: 20px; text-align: center; color: #999;">Nenalezeny žádné spoje.</p>';
								debugDiv.innerHTML = '';
							} else {
								renderConnections(parsed);
							}
						} else {
							connectionsContainer.innerHTML = '<p style="padding: 20px; color: #f44336;">Error: ' + xhr.status + '</p>';
							debugDiv.innerHTML = '';
						}
					}
				};
				
				xhr.open('GET', url, true);
				xhr.send();
			};
		})();
	</script>
</body>
</html>
