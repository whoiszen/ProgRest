function toNonNegativeInteger(value, fallback = 0) {
  const parsed = Number.parseInt(value, 10);
  if (Number.isNaN(parsed) || parsed < 0) {
    return fallback;
  }

  return parsed;
}

function toPositiveInteger(value, fallback = 1) {
  const parsed = Number.parseInt(value, 10);
  if (Number.isNaN(parsed) || parsed < 1) {
    return fallback;
  }

  return parsed;
}

function toNullableInteger(value) {
  if (value === '' || value === null || typeof value === 'undefined') {
    return null;
  }

  const parsed = Number.parseInt(value, 10);
  return Number.isNaN(parsed) ? null : parsed;
}

function toNullableNumber(value) {
  if (value === '' || value === null || typeof value === 'undefined') {
    return null;
  }

  const parsed = Number.parseFloat(value);
  return Number.isNaN(parsed) ? null : parsed;
}

async function parseResponse(response) {
  const text = await response.text();

  if (!text) {
    return {};
  }

  try {
    return JSON.parse(text);
  } catch (error) {
    return {};
  }
}

export default function sessionFlow(config = {}) {
  const normalizedExercises = Array.isArray(config.exercises) ? config.exercises : [];
  const initialTimerSeconds = toNonNegativeInteger(config.timeLimitSeconds, 0);
  const initialMission = config.activeMission ?? null;
  const urls = config.urls ?? {};

  return {
    phase: 'start',
    exercises: normalizedExercises,
    currentExIndex: 0,
    currentSet: 1,
    currentReps: '',
    currentWeight: '',
    setLogs: [],
    startedAt: '',
    totalSetsCompleted: 0,
    timerSeconds: initialTimerSeconds,
    timerInterval: null,
    restSeconds: 0,
    restInterval: null,
    restActive: false,
    timeUp: false,
    autosaveInterval: null,
    missionActive: Boolean(initialMission),
    hasResumedMission: Boolean(initialMission),
    isSaving: false,
    startingMission: false,
    exitingMission: false,
    saveStatus: initialMission ? 'Mission restored' : 'Mission not started',
    saveError: '',
    urls,
    pageHideHandler: null,
    visibilityHandler: null,

    get currentExercise() {
      return this.exercises[this.currentExIndex] ?? null;
    },

    get pivot() {
      return this.currentExercise?.pivot ?? { sets: 3, reps: 10, rest_seconds: 60 };
    },

    get timerDisplay() {
      const minutes = Math.floor(this.timerSeconds / 60);
      const seconds = this.timerSeconds % 60;
      return `${minutes}:${seconds.toString().padStart(2, '0')}`;
    },

    get restDisplay() {
      return `${this.restSeconds}s`;
    },

    get estimatedXp() {
      const base = 100;
      const setBonus = this.totalSetsCompleted * 2;
      return base + setBonus;
    },

    get progressPercent() {
      if (this.phase === 'complete') {
        return 100;
      }

      if (this.exercises.length === 0) {
        return 0;
      }

      return Math.min(100, Math.round((this.currentExIndex / this.exercises.length) * 100));
    },

    get saveIndicatorClass() {
      if (this.saveError) {
        return 'text-brand-danger';
      }

      if (this.isSaving || this.startingMission || this.exitingMission) {
        return 'text-brand-gold';
      }

      return 'text-brand-success';
    },

    get canExitMission() {
      return this.missionActive || this.setLogs.length > 0 || Boolean(this.startedAt);
    },

    init() {
      if (this.exercises.length === 0) {
        this.phase = 'complete';
        this.saveStatus = 'No exercises found for this mission';
        return;
      }

      if (initialMission) {
        this.restoreMission(initialMission);
      }

      this.startAutosaveLoop();
      this.bindLifecycleHandlers();
    },

    bindLifecycleHandlers() {
      this.pageHideHandler = () => {
        void this.persistProgress({ keepalive: true, silent: true });
      };

      this.visibilityHandler = () => {
        if (document.visibilityState === 'hidden') {
          void this.persistProgress({ keepalive: true, silent: true });
        }
      };

      window.addEventListener('pagehide', this.pageHideHandler);
      document.addEventListener('visibilitychange', this.visibilityHandler);
    },

    startAutosaveLoop() {
      clearInterval(this.autosaveInterval);
      this.autosaveInterval = window.setInterval(() => {
        if (!this.missionActive) {
          return;
        }

        void this.persistProgress({ silent: true });
      }, 15000);
    },

    restoreMission(state = {}) {
      this.phase = state.phase ?? 'exercise';
      this.startedAt = state.started_at ?? this.startedAt ?? '';
      this.timerSeconds = toNonNegativeInteger(state.timer_seconds, this.timerSeconds);
      this.currentExIndex = toNonNegativeInteger(state.current_ex_index, 0);
      this.currentSet = toPositiveInteger(state.current_set, 1);
      this.currentReps = state.current_reps ?? '';
      this.currentWeight = state.current_weight ?? '';
      this.restSeconds = toNonNegativeInteger(state.rest_seconds, 0);
      this.restActive = Boolean(state.rest_active);
      this.totalSetsCompleted = toNonNegativeInteger(
        state.total_sets_completed,
        Array.isArray(state.set_logs) ? state.set_logs.filter((log) => !log.skipped).length : 0,
      );
      this.setLogs = Array.isArray(state.set_logs) ? state.set_logs : [];
      this.timeUp = this.timerSeconds <= 0;
      this.missionActive = true;
      this.saveError = '';

      this.stopTimer();
      this.stopRestTimer();

      if (this.phase === 'exercise') {
        this.startTimer();

        if (this.restActive && this.restSeconds > 0) {
          this.startRestTimer();
        }
      }
    },

    async startSession() {
      if (this.startingMission || this.exercises.length === 0) {
        return;
      }

      this.startingMission = true;
      this.saveError = '';
      this.saveStatus = 'Starting mission...';

      try {
        const response = await this.requestJson(this.urls.activate, 'POST', {
          started_at: this.startedAt || new Date().toISOString(),
        });
        const payload = await parseResponse(response);

        if (!response.ok) {
          if (payload.redirect_url) {
            window.location.href = payload.redirect_url;
            return;
          }

          throw new Error(payload.message || 'Unable to start this mission.');
        }

        this.restoreMission(payload.mission ?? {});
        this.hasResumedMission = false;
        this.saveStatus = 'Mission started';
      } catch (error) {
        this.saveError = error.message;
        this.saveStatus = 'Unable to start mission';
      } finally {
        this.startingMission = false;
      }
    },

    startTimer() {
      this.stopTimer();

      if (this.phase !== 'exercise') {
        return;
      }

      this.timerInterval = window.setInterval(() => {
        if (this.timerSeconds > 0) {
          this.timerSeconds -= 1;
          return;
        }

        this.timeUp = true;
        this.stopTimer();
        void this.persistProgress({ silent: true });
      }, 1000);
    },

    stopTimer() {
      clearInterval(this.timerInterval);
      this.timerInterval = null;
    },

    startRestTimer() {
      this.stopRestTimer();

      if (!this.restActive || this.restSeconds <= 0) {
        this.restActive = false;
        this.restSeconds = 0;
        return;
      }

      this.restInterval = window.setInterval(() => {
        if (this.restSeconds > 0) {
          this.restSeconds -= 1;
          return;
        }

        this.restActive = false;
        this.stopRestTimer();
        void this.persistProgress({ silent: true });
      }, 1000);
    },

    stopRestTimer() {
      clearInterval(this.restInterval);
      this.restInterval = null;
    },

    async completeSet() {
      const exercise = this.currentExercise;
      if (!exercise || this.restActive) {
        return;
      }

      this.setLogs.push({
        exercise_id: exercise.id,
        set_number: this.currentSet,
        reps_completed: toNullableInteger(this.currentReps) ?? toPositiveInteger(this.pivot.reps, 10),
        weight_kg: toNullableNumber(this.currentWeight) ?? 0,
        skipped: false,
      });

      this.totalSetsCompleted += 1;
      this.currentReps = '';
      this.currentWeight = '';

      if (this.currentSet < toPositiveInteger(this.pivot.sets, 1)) {
        this.restSeconds = toNonNegativeInteger(this.pivot.rest_seconds, 0);
        this.restActive = this.restSeconds > 0;

        if (this.restActive) {
          this.startRestTimer();
        }

        this.currentSet += 1;
      } else {
        this.nextExercise();
      }

      await this.persistProgress({ silent: true });
    },

    async skipExercise() {
      const exercise = this.currentExercise;
      if (!exercise) {
        return;
      }

      for (let setNumber = 1; setNumber <= toPositiveInteger(this.pivot.sets, 1); setNumber += 1) {
        this.setLogs.push({
          exercise_id: exercise.id,
          set_number: setNumber,
          reps_completed: 0,
          weight_kg: 0,
          skipped: true,
        });
      }

      this.nextExercise();
      await this.persistProgress({ silent: true });
    },

    nextExercise() {
      this.stopRestTimer();
      this.restActive = false;
      this.restSeconds = 0;
      this.currentReps = '';
      this.currentWeight = '';

      if (this.currentExIndex + 1 < this.exercises.length) {
        this.currentExIndex += 1;
        this.currentSet = 1;
        return;
      }

      this.phase = 'complete';
      this.stopTimer();
    },

    serializeState() {
      return {
        phase: this.phase,
        started_at: this.startedAt || null,
        timer_seconds: this.timerSeconds,
        current_ex_index: this.currentExIndex,
        current_set: this.currentSet,
        current_reps: toNullableInteger(this.currentReps),
        current_weight: toNullableNumber(this.currentWeight),
        rest_seconds: this.restSeconds,
        rest_active: this.restActive,
        total_sets_completed: this.totalSetsCompleted,
        set_logs: this.setLogs,
      };
    },

    async persistProgress({ keepalive = false, silent = false } = {}) {
      if (!this.missionActive || !this.urls.save) {
        return true;
      }

      if (this.isSaving && !keepalive) {
        return false;
      }

      if (!keepalive) {
        this.isSaving = true;
      }

      if (!silent && !keepalive) {
        this.saveStatus = 'Saving progress...';
      }

      try {
        const response = await this.requestJson(this.urls.save, 'PUT', this.serializeState(), { keepalive });
        const payload = await parseResponse(response);

        if (!response.ok) {
          if (payload.redirect_url) {
            window.location.href = payload.redirect_url;
            return false;
          }

          throw new Error(payload.message || 'Unable to save mission progress.');
        }

        if (!silent && !keepalive) {
          this.saveStatus = 'Progress saved';
        }

        this.saveError = '';
        return true;
      } catch (error) {
        if (!keepalive) {
          this.saveStatus = 'Save failed';
          this.saveError = error.message;
        }

        return false;
      } finally {
        if (!keepalive) {
          this.isSaving = false;
        }
      }
    },

    async exitMission() {
      if (this.exitingMission || !this.urls.abandon) {
        return;
      }

      if (!window.confirm('Exit this mission and clear the saved progress?')) {
        return;
      }

      this.exitingMission = true;
      this.saveError = '';
      this.saveStatus = 'Exiting mission...';

      try {
        const response = await this.requestJson(this.urls.abandon, 'DELETE', {});
        const payload = await parseResponse(response);

        if (!response.ok) {
          throw new Error(payload.message || 'Unable to exit this mission.');
        }

        this.stopTimer();
        this.stopRestTimer();
        clearInterval(this.autosaveInterval);
        window.location.href = this.urls.missionsIndex ?? '/missions';
      } catch (error) {
        this.saveError = error.message;
        this.saveStatus = 'Exit failed';
      } finally {
        this.exitingMission = false;
      }
    },

    async requestJson(url, method, payload = {}, { keepalive = false } = {}) {
      const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

      return fetch(url, {
        method,
        credentials: 'same-origin',
        keepalive,
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          ...(token ? { 'X-CSRF-TOKEN': token } : {}),
        },
        body: JSON.stringify(payload),
      });
    },
  };
}
