var Sjs = function(selector) {
	var _this = this;
	this.collection = [];

	this.parseStringMultipleItems = function(str) {
		str = str.replace(/,+/g, " ").replace(/ +/g, " ").trim();
		if(str.length) {
			return str.split(" ");
		}
		return [];
	}

	this.getAll = function(selector, element) {
		return Array.from(element.querySelectorAll(selector));
	}

	if(typeof selector === "string") {
		this.collection = this.getAll(selector, document);
	}
	else if(selector instanceof Sjs) {
		this.collection = selector.collection.slice();
	}
	else if(Array.isArray(selector)) {
		this.collection = selector;
	}
	else if(selector instanceof NodeList || selector instanceof HTMLCollection) {
		this.collection = Array.from(selector);
	}
	else if(typeof selector === "object" && selector !== null) {
		this.collection.push(selector);
	}

	this.removeDuplicates = (items) => Array.from(new Set(items));

	this.forEach = function(cb) {
		cb = typeof cb === "function" ? cb : function() {};
		return this.collection.every(function(item, index) {
			var cbResult = cb.call(item, index, item);
			if((typeof cbResult === "boolean") && (cbResult === false)) {
				// "break"
				return false;
			}
			// "continue"
			return true;
		});
	}

	this.map = function(cb) {
		cb = typeof cb === "function" ? cb : function() {};
		return this.collection.map(function(item) {
			return cb.call(item, item);
		});
	}

	this.filter = function(cb) {
		cb = typeof cb === "function" ? cb : function() {};
		return this.collection.filter(function(item) {
			return cb.call(item, item);
		});
	}

	this.filterInputs = function(exclude) {
		exclude = Array.isArray(exclude) ? exclude : [];
		var tags = [
			"input",
			"select",
			"textarea"
		];
		var filtered = this.filter(item => tags.includes((item.tagName || "").toLowerCase()) && !exclude.includes((item.tagName || "").toLowerCase()));
		return new Sjs(filtered);
	}

	this.findInputs = function(exclude) {
		return this.find("*").filterInputs(exclude);
	}

	this.get = function(index) {
		if(typeof index === "undefined") {
			return this.collection;
		}
		var num = Number(index);
		if(!Number.isInteger(num)) {
			return undefined;
		}
		if(num < 0) {
			index = num + this.length;
		}
		return this.collection[index];
	}

	this.first = function() {
		return this.get(0);
	}

	this.last = function() {
		return this.get(this.collection.length - 1);
	}

	this.find = function(selector) {
		var matchingElements = [];
		this.forEach(function() {
			//window and text nodes have no descendants to search
			if(typeof this.querySelectorAll === "function") {
				matchingElements = matchingElements.concat(_this.getAll(selector, this));
			}
		});
		return new Sjs(this.removeDuplicates(matchingElements));
	}

	this.next = function() {
		var firstElement = this.first();
		return new Sjs(firstElement ? firstElement.nextElementSibling : null);
	}

	this.prev = function() {
		var firstElement = this.first();
		return new Sjs(firstElement ? firstElement.previousElementSibling : null);
	}

	this.parent = function() {
		var parentElements = [];
		this.forEach(function() {
			if(this.parentNode) {
				parentElements.push(this.parentNode);
			}
		});
		return new Sjs(this.removeDuplicates(parentElements));
	}

	this.addClass = function(classes) {
		this.parseStringMultipleItems(classes).forEach(function(classStr) {
			_this.forEach(function() {
				this.classList.add(classStr);
			});
		});
		return this;
	}

	this.removeClass = function(classes) {
		this.parseStringMultipleItems(classes).forEach(function(classStr) {
			_this.forEach(function() {
				this.classList.remove(classStr);
			});
		});
		return this;
	}

	this.toggleClass = function(classes, bool) {
		if(typeof bool === "boolean") {
			//true -> add, false -> remove
			if(bool) {
				_this.addClass(classes);
			}
			else {
				_this.removeClass(classes);
			}
		}
		else {
			this.parseStringMultipleItems(classes).forEach(function(classStr) {
				_this.forEach(function() {
					this.classList.toggle(classStr);
				});
			});
		}
		return this;
	}

	this.hasClass = function(className) {
		var firstElement = this.first();
		return firstElement ? firstElement.classList.contains(className) : false;
	}

	this.bind = function(evts, func) {
		func = typeof func === "function" ? func : function() {};
		evts = typeof evts === "string" ? evts : "";
		this.parseStringMultipleItems(evts).forEach(function(evt) {
			_this.forEach(function() {
				this.addEventListener(evt, func);
			});
		});
		return this;
	}

	this.unbind = function(evts, func) {
		evts = typeof evts === "string" ? evts.trim() : "";
		if(evts.length < 1) {
			return this.clearListeners();
		}
		this.parseStringMultipleItems(evts).forEach(function(evt) {
			_this.forEach(function() {
				this.removeEventListener(evt, func);
			});
		});
		return this;
	}

	this.clearListeners = function() {
		this.forEach(function(index) {
			if(!this.parentNode) {
				return;
			}
			var newNode = this.cloneNode(true);
			sjs.copySelectedOptions(this, newNode);
			this.parentNode.replaceChild(newNode, this);
			_this.collection[index] = newNode;
		});
		return this;
	}

	this.disable = function() {
		this.setProp("disabled", true);
		this.addClass("disabled");
		return this;
	}

	this.enable = function() {
		this.remAttr("disabled");
		this.removeClass("disabled");
		return this;
	}

	this.toHTML = function() {
		var element = this.first();
		return element ? element.outerHTML || "" : "";
	}

	this.HTML = function(code) {
		if(typeof code === "string") {
			this.forEach(function() {
				this.innerHTML = code;
			});
			return this;
		}
		var firstElement = this.first();
		return firstElement ? firstElement.innerHTML : "";
	}

	this.appendHTML = function(code) {
		if(typeof code !== "undefined") {
			this.forEach(function() {
				this.insertAdjacentHTML("beforeend", code);
			});
		}
		return this;
	}

	this.append = function(items) {
		//append all items to each item of collection
		if(!(items instanceof Sjs)) {
			items = new Sjs(items);
		}
		this.forEach(function(containerIndex) {
			var containerElement = this;
			//the last container receives the original nodes, the others a copy
			var isLastContainer = containerIndex === _this.length - 1;
			items.forEach(function() {
				containerElement.append(isLastContainer ? this : this.cloneNode(true));
			});
		});
		return this;
	}

	this.remove = function() {
		this.forEach(function() {
			this.remove();
		});
		return this;
	}

	this.style = function(data) {
		this.forEach(function() {
			for(var rule in data) {
				this.style[rule] = data[rule];
			}
		});
		return this;
	}

	this.empty = function() {
		return this.HTML("");
	}

	this.setProp = function(name, value) {
		value = value === undefined ? name : value;
		this.forEach(function() {
			this[name] = value;
		});
		return this;
	}

	this.setAttr = function(name, value) {
		value = value === undefined || value === null ? name : value;
		this.forEach(function() {
			this.setAttribute(name, value);
		});
		return this;
	}

	this.remAttr = function(name) {
		this.forEach(function() {
			this.removeAttribute(name);
		});
		return this;
	}

	this.toggleAttr = function(name, value, bool) {
		value = value === undefined || value === null ? name : value;
		if(typeof bool === "boolean") {
			_this.forEach(function() {
				//true -> set, false -> remove
				if(bool) {
					this.setAttribute(name, value);
				}
				else {
					this.removeAttribute(name);
				}
			});
		}
		else {
			_this.forEach(function() {
				if(this.hasAttribute(name)) {
					this.removeAttribute(name);
				}
				else {
					this.setAttribute(name, value);
				}
			});
		}
		return this;
	}

	this.exclude = function(data) {
		var elementsToExclude = new Sjs(data).get();
		this.collection = this.filter(element => !elementsToExclude.includes(element));
		return this;
	}

	this.serialize = function() {
		var data = {};
		//both the inputs of the collection and the ones nested inside it
		var elementsToSerialize = this.removeDuplicates(this.collection.concat(this.findInputs().get()));
		var inputsInDocumentOrder = new Sjs(elementsToSerialize).filterInputs().get();
		inputsInDocumentOrder.sort(function(firstInput, secondInput) {
			var isSecondAfterFirst = firstInput.compareDocumentPosition(secondInput) & Node.DOCUMENT_POSITION_FOLLOWING;
			return isSecondAfterFirst ? -1 : 1;
		});
		new Sjs(inputsInDocumentOrder).forEach(function() {
			//:disabled includes the inputs of a disabled fieldset
			if(!this.name || this.matches(":disabled")) {
				return true;
			}
			if(["checkbox", "radio"].includes(this.type) && !this.checked) {
				return true;
			}
			if(!this.name.includes("[]")) {
				data[this.name] = this.value;
				return true;
			}
			let name = this.name.replace("[]", "");
			if(!Array.isArray(data[name])) {
				data[name] = [];
			}
			if(this.tagName.toLowerCase() == "select") {
				let opts = Array.from(this.options).filter((item) => item.selected && Boolean(item.getAttribute("value")));
				data[name] = data[name].concat(opts.map((item) => item.value));
				return true;
			}
			data[name].push(this.value);
		});
		return data;
	}

	this.serializeString = function() {
		var serializedData = this.serialize();
		var searchParams = new URLSearchParams();
		for(var fieldName in serializedData) {
			if(Array.isArray(serializedData[fieldName])) {
				serializedData[fieldName].forEach(function(fieldValue) {
					searchParams.append(fieldName + "[]", fieldValue);
				});
			}
			else {
				searchParams.append(fieldName, serializedData[fieldName]);
			}
		}
		return searchParams.toString();
	}
}

Object.defineProperty(Sjs.prototype, "length", {
	get: function() {
		return this.collection.length;
	}
});

var sjs = (data) => new Sjs(data);

/**
 * Copies the current choice of every select (the element itself or nested ones) from sourceElement to its clone.
 */
sjs.copySelectedOptions = function(sourceElement, clonedElement) {
	if(typeof sourceElement.querySelectorAll !== "function") {
		return;
	}
	var findSelects = (element) => element.tagName === "SELECT" ? [ element ] : Array.from(element.querySelectorAll("select"));
	var clonedSelects = findSelects(clonedElement);
	findSelects(sourceElement).forEach(function(sourceSelect, selectIndex) {
		var clonedSelect = clonedSelects[selectIndex];
		clonedSelect.selectedIndex = -1;
		Array.from(sourceSelect.options).forEach(function(sourceOption, optionIndex) {
			if(sourceOption.selected) {
				clonedSelect.options[optionIndex].selected = true;
			}
		});
	});
}

var pendingReady = [];
sjs.documentReady = function(cb) {
	cb = typeof cb === "function" ? cb : function() {};
	document.readyState === "complete" ? cb() : pendingReady.push(cb);
}

document.addEventListener("readystatechange", function() {
	if(document.readyState === "complete") {
		pendingReady.forEach((cb) => cb());
		pendingReady = [];
	}
});

//global hook: receives options.data before every request, to add values to it
sjs.onAjaxAppendData = (data, options) => {};

sjs.isPlainObject = (value) => Object.prototype.toString.call(value) === "[object Object]";

//nested objects and arrays use the PHP bracket notation
sjs.appendSearchParam = function(searchParams, paramName, paramValue) {
	if(paramValue === undefined) {
		return;
	}
	if(Array.isArray(paramValue) || sjs.isPlainObject(paramValue)) {
		Object.keys(paramValue).forEach(function(nestedKey) {
			var nestedParamName = paramName + "[" + nestedKey + "]";
			sjs.appendSearchParam(searchParams, nestedParamName, paramValue[nestedKey]);
		});
		return;
	}
	searchParams.append(paramName, paramValue === null ? "" : paramValue);
}

sjs.objectToSearchParams = function(plainObject) {
	var searchParams = new URLSearchParams();
	Object.keys(plainObject).forEach(function(paramName) {
		sjs.appendSearchParam(searchParams, paramName, plainObject[paramName]);
	});
	return searchParams;
}

sjs.appendQueryString = function(url, queryString) {
	if(!queryString) {
		return url;
	}
	//the query string goes before the fragment, if any
	var fragmentStart = url.indexOf("#");
	var hasFragment = fragmentStart !== -1;
	var urlWithoutFragment = hasFragment ? url.slice(0, fragmentStart) : url;
	var fragment = hasFragment ? url.slice(fragmentStart) : "";
	var separator = urlWithoutFragment.includes("?") ? "&" : "?";
	return urlWithoutFragment + separator + queryString + fragment;
}

sjs.ajax = function(options) {
	options = typeof options === "object" && !Array.isArray(options) ? options : {};

	options.url = options.url || "";
	options.type = options.type || "GET";
	options.data = options.data || {};
	options.dataType = options.dataType || "text";
	options.success = options.success || function() {};
	options.error = options.error || function() {};
	options.complete = options.complete || function() {};
	options.onUploadProgress = options.onUploadProgress || function() {};
	options.headers = options.headers || {};

	sjs.onAjaxAppendData(options.data, options);

	var requestData = options.data;
	if(sjs.isPlainObject(requestData)) {
		requestData = sjs.objectToSearchParams(requestData);
	}

	var httpMethod = options.type.toUpperCase().trim();
	var requestUrl = options.url;
	if(httpMethod === "GET" || httpMethod === "HEAD") {
		//URLSearchParams accepts only arrays of pairs, other arrays use the PHP bracket notation
		if(Array.isArray(requestData)) {
			requestData = sjs.objectToSearchParams(requestData);
		}
		var queryString = typeof requestData === "string" ? requestData : new URLSearchParams(requestData).toString();
		requestUrl = sjs.appendQueryString(requestUrl, queryString);
		requestData = null;
	}
	else if(requestData instanceof URLSearchParams && !requestData.toString()) {
		requestData = null;
	}

	var xhr = new XMLHttpRequest();
	xhr.open(httpMethod, requestUrl, true);

	var csrfTokenMeta = document.querySelector("meta[name=CSRFToken]");
	var isSameOrigin = new URL(requestUrl, document.baseURI).origin === window.origin;
	//setRequestHeader appends to a header already set: the ones in options.headers replace the defaults
	var customHeaderNames = Object.keys(options.headers).map(headerName => headerName.toLowerCase());
	if(csrfTokenMeta && isSameOrigin && !customHeaderNames.includes("x-csrf-token")) {
		xhr.setRequestHeader("X-CSRF-TOKEN", csrfTokenMeta.getAttribute("content"));
	}
	if(!customHeaderNames.includes("x-requested-with")) {
		xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
	}

	for(var name in options.headers) {
		xhr.setRequestHeader(name, options.headers[name]);
	}

	if(xhr.upload) {
		xhr.upload.addEventListener("progress", function(e) {
			if(e.lengthComputable){
				options.onUploadProgress(e, parseInt(e.loaded / e.total * 100));
			}
		}, false);
	}

	xhr.onreadystatechange = function() {
		if(xhr.readyState !== 4) {
			return;
		}

		var response = xhr.responseText || "";
		var isSuccessfulResponse = xhr.status >= 200 && xhr.status < 300;
		if(isSuccessfulResponse) {
			switch(options.dataType) {
				case "json":
					response = response.trim();
					if(response.length) {
						try {
							response = JSON.parse(response);
						}
						catch(e) {
							isSuccessfulResponse = false;
						}
					}
				break;
				case "xml":
					//responseXML is null when the XML is not well formed
					if(xhr.responseXML) {
						response = xhr.responseXML;
					}
					else {
						isSuccessfulResponse = false;
					}
				break;
				case "html":
					//the HTML parser accepts any input, so it never fails
					response = new DOMParser().parseFromString(response, "text/html");
				break;
			}
		}

		if(isSuccessfulResponse) {
			options.success(response, xhr);
		}
		else {
			options.error(response, xhr);
		}
		options.complete(response, xhr);
	}

	if(options.dataType === "xml") {
		//parse the response as XML whatever Content-Type the server sends
		xhr.overrideMimeType("application/xml");
	}

	xhr.send(requestData);
}
