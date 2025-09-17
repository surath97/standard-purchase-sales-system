/**
 * All validation rules for the system are created in this class
 * isRequired - Field is required
 * isNIC - Value should be Sri Lankan nic
 * isNoSpecialChar - Do not allow special characters
 * isEmail - Value should be a valid email address
 * isPhoneNumber - Value must be a phone numbers
 * isNumber - Value must be a valid number
 * @type {[type]}
 */

var modalCallFrom;//This will for clear the value of it self if validation is failed
class FormValidation {
    constructor() {

    }

    isRequired(e){
        if (!e.target.value) {
            var msg = 'This field is required';
            try {
                if (e.target.dataset.validationMessage) {
                    msg = e.target.dataset.validationMessage;
                }
            } catch (e) {}
            showErrorNew(e, 'required', msg);
            return false;
        }else{
            removeError(e, 'required');
            return true;
        }
    }

    isNIC(e){
        if (e.target.value == null || e.target.value == '') {
            removeError(e, 'nic');
            return true;
        }
        if (!(e.target.value.length == 9 || e.target.value.length == 12)) {
            var msg = 'Please enter valid NIC number.';
            showErrorNew(e, 'nic', msg);
            return false;
        }else{
            removeError(e, 'nic');
            return true;
        }
    }

    isNoSpecialChar(e){
        if (e.target.value == null || e.target.value == '') {
            removeError(e, 'special_char');
            return true;
        }
        if (!(/^[a-zA-Z0-9_.*@#%^&()+=,-\s]*$/.test(String(e.target.value)))) {
            var msg = 'Do not allow special characters';
            showErrorNew(e, 'special_char', msg);
            return false;
        }else{
            removeError(e, 'special_char');
            return true;
        }
    }

    isEmail(e){
        if (e.target.value == null || e.target.value == '') {
            removeError(e, 'email');
            return true;
        }

        if (!(/^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/.test(String(e.target.value).toLowerCase()))) {
            var msg = 'Please enter valid email address';
            showErrorNew(e, 'email', msg);
            return false;
        }else {
            removeError(e, 'email');
            return true;
        }
    }

    isPhoneNumber(e){
        if (e.target.value == null || e.target.value == '') {
            removeError(e, 'phone');
            return true;
        }

        if (!(/^(\+\d{1,3}[- ]?)?\d{10}$/.test(e.target.value))) {
            var msg = 'Please enter valid phone number';
            showErrorNew(e, 'phone', msg);
            return false;
        }else {
            removeError(e, 'phone');
            return true;
        }
    }
    isWebURL(e){

        if (e.target.value == null || e.target.value == '') {
            removeError(e, 'weburl');
            return true;
        }
        var pattern = new RegExp('^(https?:\\/\\/)?'+ // protocol
            '((([a-z\\d]([a-z\\d-]*[a-z\\d])*)\\.)+[a-z]{2,}|'+ // domain name
            '((\\d{1,3}\\.){3}\\d{1,3}))'+ // OR ip (v4) address
            '(\\:\\d+)?(\\/[-a-z\\d%_.~+]*)*'+ // port and path
            '(\\?[;&a-z\\d%_.~+=-]*)?'+ // query string
            '(\\#[-a-z\\d_]*)?$','i');

        if (!pattern.test(e.target.value)) {
            var msg = 'Please enter valid web address';
            showErrorNew(e, 'weburl', msg);
            return false;
        }else {
            removeError(e, 'weburl');
            return true;
        }
    }

    isNumber(e){
        if (e.target.value == null || e.target.value == '') {
            removeError(e, 'number');
            return true;
        }
        if (isNaN(e.target.value)) {
            var msg = (e.target.dataset.validationMessage? e.target.dataset.validationMessage: 'Please enter a valid number for this field');
            showErrorNew(e, 'number', msg);
        }else {
            removeError(e, 'number');
            return true;
        }
    }

    isGraterThanMin(e){
        if (e.target.dataset && e.target.dataset.validationMin) {
            if (e.target.value < e.target.dataset.validationMin) {
                var msg = 'Min value is: '+e.target.dataset.validationMin;
                showErrorNew(e, 'min', msg);
            }else {
                removeError(e, 'min');
                return true;
            }
        }else {
            if (toUnAcc(e.target.value) <= 0) {
                var msg = 'Value must be grater than 0';
                showErrorNew(e, 'min', msg);
            }else {
                removeError(e, 'min');
                return true;
            }
        }
    }
}

function showErrorNew(e, type, msg) {
    // console.log(msg);
    $('#'+e.target.id).addClass(type);

    if ($('#'+e.target.id).siblings('.select2-container').length > 0) {
        if ($('#'+e.target.id).hasClass(type)) {
            $('#'+e.target.id).siblings('.select2-container').addClass('form-error');
            $('#'+e.target.id).siblings('.select2-container').addClass(type);
        }

        $('#'+e.target.id).siblings('.select2-container').attr('title', msg);
        $('#'+e.target.id).siblings('.select2-container').data('error-type', type);
        $('#'+e.target.id).siblings('.select2-container').attr('data-animation', 'true');
        $('#'+e.target.id).siblings('.select2-container').attr('data-content', msg);
        $('#'+e.target.id).siblings('.select2-container').attr('data-container', 'body');
        $('#'+e.target.id).siblings('.select2-container').attr('data-html', true);
        $('#'+e.target.id).siblings('.select2-container').attr('data-template', '<div class="popover bg-danger p-10" role="tooltip"><div class="arrow"></div><div class="popover-body">'+msg+'</div></div>');
        $('#'+e.target.id).siblings('.select2-container').popover('show');
        $('#'+$('#'+e.target.id).siblings('.select2-container').attr('aria-describedby')).find('.popover-body').html(msg);
    }else {
        if ($('#'+e.target.id).hasClass(type)) {
            $('#'+e.target.id).addClass('form-error');
            $('#'+e.target.id).addClass(type);
        }

        $('#'+e.target.id).attr('title', msg);
        $('#'+e.target.id).data('error-type', type);
        $('#'+e.target.id).attr('data-animation', 'true');
        $('#'+e.target.id).attr('data-content', msg);
        $('#'+e.target.id).attr('data-container', 'body');
        $('#'+e.target.id).attr('data-trigger', 'manual');
        $('#'+e.target.id).attr('data-html', true);
        $('#'+e.target.id).attr('data-template', '<div class="popover bg-danger p-10" role="tooltip"><div class="arrow"></div><div class="popover-body">'+msg+'</div></div>');
        $('#'+e.target.id).popover('show');
        $('#'+$('#'+e.target.id).attr('aria-describedby')).find('.popover-body').html(msg);
    }

    isErrorExist($(e.currentTarget).closest('form'));
}

function removeError(e, type) {
    try {
        if (e && type) {
            if ($('#'+e.target.id).hasClass(type)) {
                $('#'+e.target.id).removeClass('form-error');
                $('#'+e.target.id).siblings('.select2-container').removeClass('form-error');
                $('#'+e.target.id).removeClass(type);
                $('#'+$('#'+e.target.id).attr('aria-describedby')).remove();
                $('#'+e.target.id).siblings('.select2-container').attr('aria-describedby').remove();
                $('#'+e.target.id).popover('distroy');
                // $('#'+e.target.id).siblings('.select2-container').popover('hide');
                $('#'+e.target.id).siblings('.select2-container').popover('distroy');
                $('#'+e.target.id).siblings('.select2-container').trigger('focusout');
            }
        }
    } catch (e) {}
    isErrorExist($(e.currentTarget).closest('form'));
}

//Disable submits while errors
function isErrorExist(target = '') {
    if (target == '') {
        target = 'body';
    }
    if ($(target).find('.form-error').length > 0 ) {
        $(target).find("input[type='submit'], button[type='submit'], button.submit").prop('disabled', true);
        $(target).find('label.submit').addClass('ladel-disabled');
        return true;
    }else {
        try {
            // $('#'+target.target.id).popover('hide');
            // $('#'+target.target.id).popover('distroy');
            // $('#'+$('#'+target.target.id).attr('aria-describedby')).remove();
        } catch (e) {}
        $(target).find("input[type='submit'], button[type='submit'], button.submit").prop('disabled', false);
        $(target).find('label.submit').removeClass('ladel-disabled');
        return false;
    }
}

function clearValidationErrors(target = '') {
    if (target == '') {
        target = 'body'
    }
    $(target).find('select, input, textarea, .select2-container').removeClass('form-error');
    $('.popover').popover('hide');
    isErrorExist(target);
}

function runValidations(targetForm) {
    console.log(targetForm);
    $(targetForm).find('.isRequired').each(function (i, event) {
        var data = {'target' : {'value' : $(this).val() ,'id' : $(this).attr('id')}};
        formValidater.isRequired(data);
    });
    $(targetForm).find('.isPhoneNumber').each(function (i, event) {
        var data = {'target' : {'value' : $(this).val() ,'id' : $(this).attr('id')}};
        formValidater.isPhoneNumber(data);
    });
    $(targetForm).find('.isWebURL').each(function (i, event) {
        var data = {'target' : {'value' : $(this).val() ,'id' : $(this).attr('id')}};
        formValidater.isWebURL(data);
    });
    $(targetForm).find('.isNIC').each(function (i, event) {
        var data = {'target' : {'value' : $(this).val() ,'id' : $(this).attr('id')}};
        formValidater.isNIC(data);
    });
    $(targetForm).find('.isNoSpecialChar').each(function (i, event) {
        var data = {'target' : {'value' : $(this).val() ,'id' : $(this).attr('id')}};
        formValidater.isNoSpecialChar(data);
    });
    $(targetForm).find('.isEmail').each(function (i, event) {
        var data = {'target' : {'value' : $(this).val() ,'id' : $(this).attr('id')}};
        formValidater.isEmail(data);
    });
    $(targetForm).find('.isNumber').each(function (i, event) {
        var data = {'target' : {'value' : $(this).val() ,'id' : $(this).attr('id')}};
        formValidater.isNumber(data);
    });
    $(targetForm).find('.isGtMin').each(function (i, event) {
        var data = {'target' : {'value' : $(this).val() ,'id' : $(this).attr('id')}};
        formValidater.isGraterThanMin(data);
    });

    if (isErrorExist(targetForm)) {
        return false;
    }else {
        return true;
    }
}
var formValidater = new FormValidation();
$(document).ready(function () {

    // erp validations
    //NIC validation
    $(document).on('focusout keypress', '.isNIC', function (event) {
        if (event.type == 'keypress') {
            if(event.which == 13) {
                formValidater.isNIC(event);
            }
        }else {
            formValidater.isNIC(event);
        }
    });

    // special char validation
    $(document).on('focusout keypress', '.isNoSpecialChar', function (event) {
        if (event.type == 'keypress') {
            if(event.which == 13) {
                formValidater.isNoSpecialChar(event);
            }
        }else {
            formValidater.isNoSpecialChar(event);
        }
    });

    // email validations
    $(document).on('focusout keypress', '.isEmail', function (event) {
        if (event.type == 'keypress') {
            if(event.which == 13) {
                formValidater.isEmail(event);
            }
        }else {
            formValidater.isEmail(event);
        }
    });
    // web validations
    $(document).on('focusout keypress', '.isWebURL', function (event) {
        if (event.type == 'keypress') {
            if(event.which == 13) {
                formValidater.isWebURL(event);
            }
        }else {
            formValidater.isWebURL(event);
        }
    });

    // Phone number validations
    $(document).on('focusout keypress', '.isPhoneNumber', function (event) {
        if (event.type == 'keypress') {
            if(event.which == 13) {
                formValidater.isPhoneNumber(event);
            }
        }else {
            formValidater.isPhoneNumber(event);
        }
    });

    // Min number validation
    $(document).on('focusout keypress', '.isGtMin', function (event) {
        if (event.type == 'keypress') {
            if(event.which == 13) {
                formValidater.isGraterThanMin(event);
            }
        }else {
            formValidater.isGraterThanMin(event);
        }
    });

    // numbers validations
    $(document).on('focusout keypress', '.isNumber', function (event) {
        if (event.type == 'keypress') {
            if(event.which == 13) {
                formValidater.isNumber(event);
            }
        }else {
            formValidater.isNumber(event);
        }
    });

    // required validations
    $(document).on('focusout change keypress', '.isRequired', function (event) {
        if (event.type == 'keypress') {
            if(event.which == 13) {
                formValidater.isRequired(event);
            }
        }else {
            formValidater.isRequired(event);
        }
    });


    //Clear all errors
    $('input[type="reset"], button[type="reset"], .nav a').click(function () {
        clearValidationErrors();
    });

    $('.lbl-required').append(
        '<span class="text-danger-600"> *</span>'
    );

    /**
     * This will clear all the validation errors of the modal when it close. Also this will clear the value of called input
     * @return {[type]} [description]
     */

    $(".clearOnClose").on("hidden.bs.modal", function () {
        clearValidationErrors(this);
        $(this).find('form').find("input[type=text], textarea, select").val("");
        $(modalCallFrom).val('');
        try {
            refreshSelect2(modalCallFrom);
        } catch (e) {
        }
    });

    $(document).on('keyup', 'input, textarea', function () {
        $(this).removeClass('input-error');
    });

});
