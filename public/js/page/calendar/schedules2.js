'use strict';

/*eslint-disable*/
var ScheduleList = [];

var SCHEDULE_CATEGORY = [  
  'task'
];
// constructor
function ScheduleInfo() {
  this.id = null;
  this.calendarId = null;

  this.title = null;
  this.body = null;
  this.start = null;
  this.end = null;
  this.category = '';
  this.dueDateClass = '';

  this.color = null;
  this.bgColor = null;
  this.dragBgColor = null;
  this.borderColor = null;
  this.customStyle = '';

  this.isFocused = false;
  this.isPending = false;
  this.isVisible = true;
  this.isReadOnly = false;
  this.goingDuration = 0;
  this.comingDuration = 0;
  this.recurrenceRule = '';

  this.raw = {
    memo: '',
    hasToOrCc: false,
    hasRecurrenceRule: false,
    location: null,
    class: 'public', // or 'private'
    creator: {
      name: '',
      avatar: '',
      company: '',
      email: '',
      phone: ''
    }
  };
}
//time generate and create schedule

function generateRandomSchedule(calendar, renderStart, renderEnd) {
  var schedule = new ScheduleInfo();

    schedule.id = '1';
    schedule.calendarId = calendar.id;

    schedule.title = 'HOLA';
    schedule.body =  'Hola2';
    schedule.isReadOnly = true;
    schedule.start = moment();
    schedule.end = moment();


    schedule.isPrivate = false;
    schedule.location = 'Casa';
    schedule.attendees = 'Yolo1';
    schedule.recurrenceRule = '';

    schedule.color = calendar.color;
    schedule.bgColor = calendar.bgColor;
    schedule.dragBgColor = calendar.dragBgColor;
    schedule.borderColor = calendar.borderColor;

    schedule.raw.memo ='Hola 123';
    schedule.raw.creator.name = 'Marlon';
    schedule.raw.creator.avatar = '';
    schedule.raw.creator.company = 'work';
    schedule.raw.creator.email = 'user@gmail.com';
    schedule.raw.creator.phone = '78592615';

    ScheduleList.push(schedule);
}




